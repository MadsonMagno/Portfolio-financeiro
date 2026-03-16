@echo off
title Worker Laravel - Controle Financeiro
color 0A
setlocal enabledelayedexpansion

:: ==============================================
:: CONFIGURAÇÕES PRINCIPAIS
:: ==============================================
set PHP_BIN=C:\xampp\php\php.exe
set PROJECT_PATH=C:\xampp\htdocs\projetos\financeiro
set LOCK_FILE=%PROJECT_PATH%\storage\framework\worker.lock
set LOG_FILE=%PROJECT_PATH%\storage\logs\worker_%date:~-4,4%%date:~-7,2%%date:~-10,2%.log

:: ==============================================
:: PARÂMETROS DO WORKER
:: ==============================================
set QUEUE_PARAMS=--queue=default --tries=3 --timeout=3700 --sleep=10 --memory=256 --stop-when-empty

:: ==============================================
:: INÍCIO DA EXECUÇÃO
:: ==============================================
echo [%date% %time%] ===== INÍCIO DO WORKER ===== >> "%LOG_FILE%"

:: Verificar se já existe uma instância em execução
if exist "%LOCK_FILE%" (
    echo [%date% %time%] Worker já em execução. Saindo. >> "%LOG_FILE%"
    exit /b 1
)

:: Criar arquivo de lock
echo %date% %time% > "%LOCK_FILE%"

:: Executar o worker
cd /d "%PROJECT_PATH%"
"%PHP_BIN%" artisan queue:work %QUEUE_PARAMS%
set EXIT_CODE=!errorlevel!

:: Registrar resultado
echo [%date% %time%] Worker finalizado. Código: !EXIT_CODE! >> "%LOG_FILE%"

:: Remover arquivo de lock
del "%LOCK_FILE%"

:: ==============================================
:: CONTROLE DE REINÍCIO
:: ==============================================
if !EXIT_CODE! == 0 (
    echo [%date% %time%] Processamento concluído com sucesso >> "%LOG_FILE%"
    timeout /t 300 >nul
) else (
    echo [%date% %time%] Erro detectado. Reiniciando em 30 segundos >> "%LOG_FILE%"
    timeout /t 30 >nul
)

:: ==============================================
:: REINÍCIO CONTROLADO
:: ==============================================
echo [%date% %time%] Reiniciando worker... >> "%LOG_FILE%"
endlocal
start "" "%~f0"
exit
r finalizado. Código: !EXIT_CODE! >> "%LOG_FILE%"

:: Remover arquivo de lock
del "%LOCK_FILE%"

:: ==============================================
:: CONTROLE DE REINÍCIO
:: ==============================================
if !EXIT_CODE! == 0 (
    echo [%date% %time%] Processamento concluído com sucesso >> "%LOG_FILE%"
    timeout /t 300 >nul
) else (
    echo [%date% %time%] Erro detectado. Reiniciando em 30 segundos >> "%LOG_FILE%"
    timeout /t 30 >nul
)

:: ==============================================
:: REINÍCIO CONTROLADO
:: ==============================================
echo [%date% %time%] Reiniciando worker... >> "%LOG_FILE%"
endlocal
start "" "%~f0"
exit