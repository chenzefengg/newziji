$phpExe = Join-Path $PSScriptRoot "tools\\php\\php-8.5\\php.exe"

if (!(Test-Path $phpExe)) {
  Write-Error "未找到本地 PHP，可执行文件路径：$phpExe"
  exit 1
}

Write-Host "PHP 版本："
& $phpExe -v

Write-Host ""
Write-Host "关键扩展："
& $phpExe -m | Select-String -Pattern "^fileinfo$","^mbstring$","^mysqli$","^PDO$","^pdo_mysql$"
