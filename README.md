# ParkEasy App

A simple parking slot booking web application built using PHP, Apache, MySQL (RDS), Docker, and AWS services.

## Features
- Book a parking slot
- View booking details
- Stores data in AWS RDS MySQL database
- Deployed on AWS EC2 / ECS (Fargate ready)
- Dockerized application

## Tech Stack
- PHP (Apache)
- MySQL (AWS RDS)
- AWS EC2
- AWS ECS (Fargate)
- AWS ECR
- Docker
- VPC Networking

## Architecture
Frontend (PHP) → Backend (PHP API) → RDS MySQL

## How to Run Locally
```bash
docker build -t parkeasy .
docker run -p 8080:80 parkeasy
