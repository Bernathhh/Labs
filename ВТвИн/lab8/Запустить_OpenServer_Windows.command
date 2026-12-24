#!/bin/zsh
# Запуск OpenServer 5.4.3 внутри Windows 11 (Parallels)
open -a "Parallels Desktop"
prlctl start "Windows 11" >/dev/null 2>&1 || true
for i in $(seq 1 30); do
  prlctl exec "Windows 11" cmd /c "echo OK" >/dev/null 2>&1 && break
  sleep 2
done
B64=$(printf '%s' 'if (-not (Get-Process "Open Server*" -ErrorAction SilentlyContinue)) { Start-Process "C:\OpenServer\Open Server Panel.exe" -WorkingDirectory "C:\OpenServer" }; Start-Sleep 2; Start-Process "http://site/"' | iconv -t UTF-16LE | base64 | tr -d '\n')
prlctl exec "Windows 11" --current-user powershell -NoProfile -EncodedCommand "$B64"
