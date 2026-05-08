$phpExe = Join-Path $PSScriptRoot "tools\\php\\php-8.5\\php.exe"

if (!(Test-Path $phpExe)) {
  Write-Error "未找到本地 PHP，可执行文件路径：$phpExe"
  exit 1
}

Write-Host "正在启动 PHP 本地服务：http://127.0.0.1:8000"
& $phpExe -S 127.0.0.1:8000 -t $PSScriptRoot
