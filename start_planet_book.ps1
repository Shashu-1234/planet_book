$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$storage = Join-Path $projectRoot 'storage'
New-Item -ItemType Directory -Path $storage -Force | Out-Null

function Test-ListeningPort([int] $Port) {
    $client = New-Object System.Net.Sockets.TcpClient
    try {
        $result = $client.BeginConnect('127.0.0.1', $Port, $null, $null)
        return $result.AsyncWaitHandle.WaitOne(500) -and $client.Connected
    } catch {
        return $false
    } finally {
        $client.Close()
    }
}

if (-not (Test-ListeningPort 3306)) {
    Start-Process -FilePath 'C:\xampp\mysql\bin\mysqld.exe' `
        -ArgumentList '--defaults-file=C:\xampp\mysql\bin\my.ini', '--standalone' `
        -WorkingDirectory 'C:\xampp' `
        -WindowStyle Hidden
}

if (-not (Test-ListeningPort 8087)) {
    Start-Process -FilePath 'C:\xampp\php\php.exe' `
        -ArgumentList '-S', '127.0.0.1:8087', '-t', (Join-Path $projectRoot 'public'), (Join-Path $projectRoot 'dev_router.php') `
        -WorkingDirectory $projectRoot `
        -WindowStyle Hidden `
        -RedirectStandardOutput (Join-Path $storage 'php-dev-out.log') `
        -RedirectStandardError (Join-Path $storage 'php-dev-error.log')
}

$deadline = (Get-Date).AddSeconds(15)
do {
    Start-Sleep -Milliseconds 500
} until ((Test-ListeningPort 8087) -or (Get-Date) -gt $deadline)

if (-not (Test-ListeningPort 8087)) {
    throw 'Planet Book server could not start. Check storage/php-dev-error.log.'
}

Start-Process 'http://127.0.0.1:8087/'
