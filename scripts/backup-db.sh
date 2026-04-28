#!/bin/bash

DATE=$(date +%F-%H-%M)
BACKUP_DIR=/home/ubuntu/backups/db

DB_HOST=parkeasy-1.ctw08k8oq194.ap-south-1.rds.amazonaws.com
DB_USER=admin
DB_PASS=solutionara123
DB_NAME=parkeasydb

mkdir -p $BACKUP_DIR

mysqldump -h $DB_HOST -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/parkeasy-db-$DATE.sql

echo "Database backup completed: $BACKUP_DIR/parkeasy-db-$DATE.sql"
