$ErrorActionPreference = "Stop"

Write-Host ""
Write-Host "CyberShield - Confidential View Only Fix" -ForegroundColor Cyan
Write-Host ""

$EmployeeController = ".\app\Http\Controllers\EmployeeController.php"
$AccessRequestView = ".\resources\views\employee\access-request.blade.php"

if (-not (Test-Path $EmployeeController)) {
    Write-Host "EmployeeController.php not found." -ForegroundColor Red
    exit
}

if (-not (Test-Path $AccessRequestView)) {
    Write-Host "access-request.blade.php not found." -ForegroundColor Red
    exit
}

Write-Host "Backing up current files..." -ForegroundColor Yellow

Copy-Item $EmployeeController "$EmployeeController.bak" -Force
Copy-Item $AccessRequestView "$AccessRequestView.bak" -Force

# ============================================================
# ACCESS REQUEST PAGE
# Confidential => View Only ONLY
# ============================================================

$blade = Get-Content $AccessRequestView -Raw

if ($blade -notmatch "CYBERSHIELD_CONFIDENTIAL_VIEW_ONLY_UI") {

    $pattern = '(?s)(\s*<option\s+value="download"[^>]*>.*?</option>)'

    $match = [regex]::Match(
        $blade,
        $pattern
    )

    if ($match.Success) {

        $downloadOption =
            $match.Groups[1].Value

        $replacement = @'

                                {{-- CYBERSHIELD_CONFIDENTIAL_VIEW_ONLY_UI --}}

                                @if(
                                    strtolower(
                                        trim(
                                            (string) (
                                                $selectedRequest->file->classification
                                                ?? ''
                                            )
                                        )
                                    ) !== 'confidential'
                                )

__DOWNLOAD_OPTION__

                                @endif
'@

        $replacement =
            $replacement.Replace(
                "__DOWNLOAD_OPTION__",
                $downloadOption
            )

        $blade =
            $blade.Substring(
                0,
                $match.Index
            ) +
            $replacement +
            $blade.Substring(
                $match.Index +
                $match.Length
            )

        Set-Content `
            -Path $AccessRequestView `
            -Value $blade `
            -Encoding UTF8

        Write-Host "Access Request UI fixed." -ForegroundColor Green
    }
    else {
        Write-Host "Download option not found in access-request.blade.php" -ForegroundColor Red
    }
}
else {
    Write-Host "Access Request UI already fixed." -ForegroundColor Yellow
}


# ============================================================
# BACKEND SECURITY
# Confidential => cannot manually submit download permission
# ============================================================

$controller =
    Get-Content $EmployeeController -Raw

if ($controller -notmatch "CYBERSHIELD_CONFIDENTIAL_VIEW_ONLY_BACKEND") {

    $approveStart =
        $controller.IndexOf(
            "public function approveRequest"
        )

    if ($approveStart -lt 0) {

        Write-Host "approveRequest() not found." -ForegroundColor Red
        exit

    }

    $approvePart =
        $controller.Substring(
            $approveStart
        )

    $ownerPattern =
        '(?s)if\s*\(\s*\$file->user_id\s*!=\s*Auth::id\(\)\s*\)\s*\{\s*abort\(403\);\s*\}'

    $ownerMatch =
        [regex]::Match(
            $approvePart,
            $ownerPattern
        )

    if (-not $ownerMatch.Success) {

        Write-Host "Owner validation block not found." -ForegroundColor Red
        exit

    }

    $insertAt =
        $approveStart +
        $ownerMatch.Index +
        $ownerMatch.Length

    $guard = @'


        /*
        |--------------------------------------------------------------------------
        | CYBERSHIELD_CONFIDENTIAL_VIEW_ONLY_BACKEND
        |--------------------------------------------------------------------------
        |
        | Confidential files have only one employee permission:
        | View Only.
        |
        */

        if (
            strtolower(
                trim(
                    (string) $file->classification
                )
            ) === 'confidential'
            &&
            $request->permission !== 'view'
        ) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Confidential files can only be granted View Only access.'
                );

        }


'@

    $controller =
        $controller.Substring(
            0,
            $insertAt
        ) +
        $guard +
        $controller.Substring(
            $insertAt
        )

    Set-Content `
        -Path $EmployeeController `
        -Value $controller `
        -Encoding UTF8

    Write-Host "Backend confidential permission rule fixed." -ForegroundColor Green
}
else {
    Write-Host "Backend already fixed." -ForegroundColor Yellow
}


Write-Host ""
Write-Host "Checking PHP..." -ForegroundColor Cyan

php -l $EmployeeController

Write-Host ""
Write-Host "Clearing Laravel cache..." -ForegroundColor Cyan

php artisan view:clear
php artisan route:clear
php artisan optimize:clear

Write-Host ""
Write-Host "DONE" -ForegroundColor Green
Write-Host "Confidential = View Only ONLY" -ForegroundColor Green
Write-Host "Internal = existing permissions unchanged" -ForegroundColor Green