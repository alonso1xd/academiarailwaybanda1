#!/usr/bin/env sh
PORT_NUM="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT_NUM}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT_NUM}>/g" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
