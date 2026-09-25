$ErrorActionPreference = "Stop"

$path = ".\resources\views\employee\access-request.blade.php"

if (-not (Test-Path $path)) {
    throw "File not found: $path"
}

$backup = "$path.reason-gap-backup"
Copy-Item $path $backup -Force

$content = [System.IO.File]::ReadAllText((Resolve-Path $path))

if ($content -notmatch 'class="detail-box full-width reason-box"') {

    $pattern = '(?s)<div class="detail-box full-width">\s*<div class="detail-label">\s*Reason For Request\s*</div>'

    $replacement = @"
<div class="detail-box full-width reason-box">

                <div class="detail-label">
                    Reason For Request
                </div>
"@

    $newContent = [regex]::Replace(
        $content,
        $pattern,
        $replacement,
        1
    )

    if ($newContent -eq $content) {
        throw "Reason For Request section could not be found."
    }

    $content = $newContent
}

if ($content -notmatch 'CYBERSHIELD_REASON_GAP_NORMAL_FIX') {

    $css = @"

    /* CYBERSHIELD_REASON_GAP_NORMAL_FIX */

    .detail-grid {
        align-items: start;
        grid-auto-rows: auto;
    }

    .detail-box.reason-box {
        min-height: 0 !important;
        height: auto !important;
        align-self: start;
        padding-top: 18px;
        padding-bottom: 18px;
    }

    .detail-box.reason-box .detail-label {
        margin-bottom: 8px;
    }

    .detail-box.reason-box .detail-value {
        line-height: 1.5;
        margin: 0;
    }

"@

    $marker = '    .detail-box.full-width {'

    $index = $content.IndexOf($marker)

    if ($index -lt 0) {
        throw "CSS section could not be found."
    }

    $content = $content.Insert(
        $index,
        $css
    )
}

$utf8NoBom = New-Object System.Text.UTF8Encoding($false)

[System.IO.File]::WriteAllText(
    (Resolve-Path $path),
    $content,
    $utf8NoBom
)

Write-Host ""
Write-Host "Reason For Request spacing fixed." -ForegroundColor Green
Write-Host "Backup created: $backup" -ForegroundColor Green

php artisan view:clear
php artisan optimize:clear

Write-Host ""
Write-Host "DONE - Press Ctrl+F5 in browser." -ForegroundColor Cyan
