#!/bin/zsh
cd "$(dirname "$0")" || exit 1
export PATH="/opt/homebrew/bin:/usr/local/bin:$PATH"
echo "Откройте в браузере http://127.0.0.1:8082/"
echo "Для остановки нажмите Ctrl+C"
php -S 127.0.0.1:8082 -t public
