# Mengatur file .env untuk EduMeet (dijalankan otomatis oleh pasang.bat)
param([string]$Path = ".env")

$settings = [ordered]@{
  APP_NAME           = 'EduMeet'
  APP_LOCALE         = 'id'
  APP_FALLBACK_LOCALE= 'id'
  DB_CONNECTION      = 'mysql'
  DB_HOST            = '127.0.0.1'
  DB_PORT            = '3306'
  DB_DATABASE        = 'edumeet_db'
  DB_USERNAME        = 'root'
  DB_PASSWORD        = ''
  SESSION_DRIVER     = 'file'
  CACHE_STORE        = 'file'
  QUEUE_CONNECTION   = 'sync'
}

if (-not (Test-Path $Path)) { Copy-Item ".env.example" $Path }
$lines = [System.Collections.Generic.List[string]](Get-Content $Path)

foreach ($key in $settings.Keys) {
  $pattern = '^\s*#?\s*' + [regex]::Escape($key) + '='
  $done = $false
  for ($i = 0; $i -lt $lines.Count; $i++) {
    if ($lines[$i] -match $pattern) { $lines[$i] = "$key=$($settings[$key])"; $done = $true; break }
  }
  if (-not $done) { $lines.Add("$key=$($settings[$key])") }
}

[System.IO.File]::WriteAllLines((Resolve-Path $Path), $lines)
Write-Host ".env berhasil diatur untuk EduMeet."
