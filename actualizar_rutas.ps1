# Script para actualizar todas las rutas del chambeador
# Ejecutar en PowerShell

$files = Get-ChildItem "c:\xampp\htdocs\Chambitas\resources\views\chambeador\*.blade.php" -Recurse

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    
    # Actualizar todas las rutas
    $content = $content -replace "route\('Dashboard'\)", "route('chambeador.dashboard')"
    $content = $content -replace "route\('servicios'\)", "route('chambeador.servicios')"
    $content = $content -replace "route\('propuestas'\)", "route('chambeador.propuestas')"
    $content = $content -replace "route\('mensajes'\)", "route('chambeador.mensajes')"
    $content = $content -replace "route\('miperfil'\)", "route('chambeador.miperfil')"
    $content = $content -replace "route\('miperfiledit'\)", "route('chambeador.miperfiledit')"
    $content = $content -replace "route\('modificarpropuesta'\)", "route('chambeador.modificarpropuesta')"
    $content = $content -replace "route\('aceptarchambero'\)", "route('chambeador.aceptarchambero')"
    $content = $content -replace "route\('generarpropuesta'\)", "route('chambeador.generarpropuesta')"
    
    Set-Content $file.FullName $content -NoNewline
}

# Actualizar auth/login.blade.php
$loginFile = "c:\xampp\htdocs\Chambitas\resources\views\auth\login.blade.php"
$content = Get-Content $loginFile -Raw
$content = $content -replace "route\('Dashboard'\)", "route('chambeador.dashboard')"
Set-Content $loginFile $content -NoNewline

Write-Host "✅ Rutas actualizadas correctamente!"
