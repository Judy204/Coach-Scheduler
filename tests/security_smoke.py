"""Run with python -m unittest discover -s tests -p security_smoke.py."""
import http.cookiejar
import os
from pathlib import Path
import re
import shutil
import socket
import subprocess
import tempfile
import time
import unittest
import urllib.error
import urllib.parse
import urllib.request

ROOT = Path(__file__).resolve().parents[1]
PHP = shutil.which("php")


class SourceChecks(unittest.TestCase):
    def test_mutation_views_use_shared_guard_and_tokens(self):
        for name in ("addClass", "addCoach", "assignCoach", "deleteClass",
                     "modifyCoach", "classesByCoach"):
            text = (ROOT / "views" / (name + ".php")).read_text(encoding="utf-8")
            self.assertIn("controller/initSession.php", text)
            for form in re.findall(r'<form\b[^>]*method="post"[^>]*>(.*?)</form>', text, re.S):
                self.assertIn('name="csrf"', form, name)
        text = (ROOT / "views/classesByCoach.php").read_text(encoding="utf-8")
        self.assertNotIn("$_GET['unassign']", text)
        guard = (ROOT / "controller/auth.php").read_text(encoding="utf-8")
        self.assertIn("requireCsrf();", guard)

    def test_database_configuration_and_errors(self):
        text = (ROOT / "model/model.php").read_text(encoding="utf-8")
        self.assertIn("COACH_DB_PASSWORD", text)
        self.assertNotIn('$pass  = ""', text)
        self.assertNotRegex(text, r'die\([^\n]*getMessage')


@unittest.skipUnless(PHP, "PHP CLI is unavailable")
class HttpChecks(unittest.TestCase):
    def test_login_and_csrf(self):
        with tempfile.TemporaryDirectory() as temp:
            env = os.environ.copy()
            env["SMOKE_PASSWORD"] = "test-only-password"
            hashed = subprocess.check_output(
                [PHP, "-r", 'echo password_hash(getenv("SMOKE_PASSWORD"), PASSWORD_DEFAULT);'],
                env=env, text=True)
            env["COACH_ADMIN_PASSWORD_HASH"] = hashed
            with socket.socket() as sock:
                sock.bind(("127.0.0.1", 0))
                port = sock.getsockname()[1]
            server = subprocess.Popen(
                [PHP, "-d", "session.save_path=" + temp, "-S", "127.0.0.1:" + str(port),
                 "-t", str(ROOT / "views")], env=env,
                stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
            try:
                base = "http://127.0.0.1:" + str(port) + "/"
                client = urllib.request.build_opener(
                    urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
                for _ in range(50):
                    try:
                        page = client.open(base + "index.php", timeout=1).read().decode()
                        break
                    except urllib.error.URLError:
                        time.sleep(0.1)
                else:
                    self.fail("PHP server did not start")
                self.assertIn("Administrator sign-in", page)
                token = re.search(r'name="csrf" value="([^"]+)"', page).group(1)
                def post(path, data):
                    return client.open(base + path, urllib.parse.urlencode(data).encode())
                page = post("login.php", {"csrf": token, "password": env["SMOKE_PASSWORD"]}).read().decode()
                self.assertIn("What would you like to do?", page)
                with self.assertRaises(urllib.error.HTTPError) as error:
                    post("deleteClass.php", {"submitDelete": "1", "classID": "CL1", "csrf": "invalid"})
                self.assertEqual(error.exception.code, 403)
                with self.assertRaises(urllib.error.HTTPError) as error:
                    post("logout.php", {})
                self.assertEqual(error.exception.code, 403)
            finally:
                server.terminate()
                server.wait(timeout=5)


if __name__ == "__main__":
    unittest.main()
