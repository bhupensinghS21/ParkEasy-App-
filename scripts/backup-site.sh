#!/bin/bash

DATE=$(date +%F-%H-%M)
BACKUP_DIR=/home/ubuntu/backups/site

mkdir -p $BACKUP_DIR

tar -czvf $BACKUP_DIR/parkeasy-site-$DATE.tar.gz /var/www/html/parkeasy

echo "Website backup completed: $BACKUP_DIR/parkeasy-site-$DATE.tar.gz"
