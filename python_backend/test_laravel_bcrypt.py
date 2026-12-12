import bcrypt
import subprocess

password = b"TestPassword123!"

# Python creates bcrypt hash
hashed = bcrypt.hashpw(
    password,
    bcrypt.gensalt(rounds=12)
).decode()

# PHP verifies Python hash
result = subprocess.run(
    [
        r"C:\xampp\php\php.exe",
        "-r",
        'echo password_verify("TestPassword123!", $argv[1]) ? "SUCCESS" : "FAILED";',
        hashed
    ],
    capture_output=True,
    text=True
)

print("Python Hash:", hashed[:4])
print("PHP Verification:", result.stdout)

if result.returncode != 0:
    print("PHP Error:", result.stderr)
