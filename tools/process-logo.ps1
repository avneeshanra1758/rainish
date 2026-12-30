Add-Type -AssemblyName System.Drawing

$src = "C:\Users\ADMIN\.cursor\projects\c-xampp-htdocs-rainish\assets\c__Users_ADMIN_AppData_Roaming_Cursor_User_workspaceStorage_04946edf3c1b71df93ef4057768b4500_images_fulllogo_transparent_nobuffer-1d65b17c-d217-4a13-b157-86676ff7a09a.png"
$outDir = "C:\xampp\htdocs\rainish\assets\images\icons"

if (-not (Test-Path $src)) { throw "Source not found: $src" }
if (-not (Test-Path $outDir)) { New-Item -ItemType Directory -Path $outDir | Out-Null }

$bmp = New-Object System.Drawing.Bitmap $src
Write-Host ("Source: {0}x{1} format={2}" -f $bmp.Width, $bmp.Height, $bmp.PixelFormat)

function Get-Luma([int]$r, [int]$g, [int]$b) {
  return (0.2126 * $r + 0.7152 * $g + 0.0722 * $b)
}

$minX = $bmp.Width
$minY = $bmp.Height
$maxX = 0
$maxY = 0
$out = New-Object System.Drawing.Bitmap $bmp.Width, $bmp.Height, ([System.Drawing.Imaging.PixelFormat]::Format32bppArgb)

for ($y = 0; $y -lt $bmp.Height; $y++) {
  for ($x = 0; $x -lt $bmp.Width; $x++) {
    $c = $bmp.GetPixel($x, $y)
    $luma = Get-Luma $c.R $c.G $c.B
    if ($c.A -lt 10 -or ($luma -lt 28 -and $c.R -lt 40 -and $c.G -lt 40 -and $c.B -lt 40)) {
      $out.SetPixel($x, $y, [System.Drawing.Color]::FromArgb(0, 0, 0, 0))
    } else {
      $out.SetPixel($x, $y, $c)
      if ($x -lt $minX) { $minX = $x }
      if ($y -lt $minY) { $minY = $y }
      if ($x -gt $maxX) { $maxX = $x }
      if ($y -gt $maxY) { $maxY = $y }
    }
  }
}

$pad = 8
$minX = [Math]::Max(0, $minX - $pad)
$minY = [Math]::Max(0, $minY - $pad)
$maxX = [Math]::Min($bmp.Width - 1, $maxX + $pad)
$maxY = [Math]::Min($bmp.Height - 1, $maxY + $pad)
$cw = $maxX - $minX + 1
$ch = $maxY - $minY + 1
Write-Host ("Crop: {0}x{1}" -f $cw, $ch)

$cropped = New-Object System.Drawing.Bitmap $cw, $ch, ([System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
$g = [System.Drawing.Graphics]::FromImage($cropped)
$g.Clear([System.Drawing.Color]::Transparent)
$g.DrawImage($out, (New-Object System.Drawing.Rectangle 0, 0, $cw, $ch), $minX, $minY, $cw, $ch, [System.Drawing.GraphicsUnit]::Pixel)
$g.Dispose()

$dest = Join-Path $outDir "logo.png"
$cropped.Save($dest, [System.Drawing.Imaging.ImageFormat]::Png)
Write-Host "Saved $dest"

$light = New-Object System.Drawing.Bitmap $cw, $ch, ([System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
for ($y = 0; $y -lt $ch; $y++) {
  for ($x = 0; $x -lt $cw; $x++) {
    $c = $cropped.GetPixel($x, $y)
    if ($c.A -lt 10) {
      $light.SetPixel($x, $y, [System.Drawing.Color]::FromArgb(0, 0, 0, 0))
      continue
    }
    $sat = [Math]::Max($c.R, [Math]::Max($c.G, $c.B)) - [Math]::Min($c.R, [Math]::Min($c.G, $c.B))
    $luma = Get-Luma $c.R $c.G $c.B
    if ($sat -lt 35 -and $luma -gt 40 -and $luma -lt 200) {
      $light.SetPixel($x, $y, [System.Drawing.Color]::FromArgb($c.A, 245, 245, 245))
    } else {
      $light.SetPixel($x, $y, $c)
    }
  }
}
$destLight = Join-Path $outDir "logo-light.png"
$light.Save($destLight, [System.Drawing.Imaging.ImageFormat]::Png)
Write-Host "Saved $destLight"

$iconH = [int]([Math]::Round($ch * 0.62))
$fav = New-Object System.Drawing.Bitmap 128, 128, ([System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
$gf = [System.Drawing.Graphics]::FromImage($fav)
$gf.Clear([System.Drawing.Color]::Transparent)
$gf.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
$gf.DrawImage($cropped, (New-Object System.Drawing.Rectangle 8, 8, 112, 112), 0, 0, $cw, $iconH, [System.Drawing.GraphicsUnit]::Pixel)
$gf.Dispose()
$destFav = Join-Path $outDir "favicon.png"
$fav.Save($destFav, [System.Drawing.Imaging.ImageFormat]::Png)
Write-Host "Saved $destFav"

$bmp.Dispose()
$out.Dispose()
$cropped.Dispose()
$light.Dispose()
$fav.Dispose()
Write-Host "Done"
