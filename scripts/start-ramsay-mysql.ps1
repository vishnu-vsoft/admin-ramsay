# Start local MySQL instance (ramsay) for this project on port 3306.
$projectRoot = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path
$myIni = Join-Path $projectRoot "my.ini"
$mysqld = "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqld.exe"

function Test-PortListening([int]$Port) {
    return [bool](Get-NetTCPConnection -LocalPort $Port -State Listen -ErrorAction SilentlyContinue)
}

if (Test-PortListening 3306) {
    Write-Host "Project MySQL is already listening on port 3306."
    exit 0
}

if (-not (Test-Path $myIni)) {
    Write-Error "Missing $myIni. Run project setup first."
    exit 1
}

if (-not (Test-Path $mysqld)) {
    Write-Error "MySQL 8.4 not found at $mysqld"
    exit 1
}

Start-Process -FilePath $mysqld -ArgumentList "--defaults-file=$myIni" -WindowStyle Hidden
Start-Sleep -Seconds 6

if (Test-PortListening 3306) {
    Write-Host "Local MySQL started (database: ramsay, port: 3306)"
} else {
    Write-Error "MySQL did not bind to port 3306. Check E:\admin1\mysql-data\*.err"
    exit 1
}
