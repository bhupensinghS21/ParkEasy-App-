# ParkEasy - Project Documentation

## Overview
ParkEasy is a lightweight parking slot booking web application built as a cloud deployment project using AWS Free Tier services.

The purpose of this project is to demonstrate practical deployment using:

- PHP + Apache
- MySQL / AWS RDS
- Docker
- AWS EC2
- AWS ECR
- AWS ECS (Fargate)
- VPC Networking
- GitHub Version Control

---

## Business Use Case

Users can:

- Enter booking details
- Reserve parking slots
- Store booking data in database
- Admin can review bookings

---

## Architecture

User Browser  
↓  
PHP Apache App  
↓  
AWS RDS MySQL Database

Containerized Flow:

Docker Image  
↓  
Amazon ECR  
↓  
Amazon ECS Fargate Service

---

## Infrastructure Used

### AWS Services

- VPC
- Public / Private Subnets
- Security Groups
- EC2 Ubuntu Instance
- RDS MySQL
- ECR Repository
- ECS Cluster
- ECS Task Definition
- ECS Service

---

## Application Files

- index.php → Main booking form
- bookings.php → Booking records page
- Dockerfile → Container build file
- README.md → Project summary

---

## Deployment Steps Completed

1. Created AWS VPC
2. Created Subnets
3. Created Security Groups
4. Launched EC2 Ubuntu
5. Installed Apache + PHP
6. Created RDS MySQL
7. Connected PHP app to DB
8. Built Docker image
9. Created ECR repo
10. Pushed image to ECR
11. Created ECS cluster
12. Created ECS service

---

## Database

Database Name: parkeasydb

Table: bookings

Fields:

- id
- fullname
- vehicle_number
- slot_number
- booking_date
- created_at

---

## Security Notes

- Use IAM user, not root
- Restrict Security Group ports
- Store secrets in AWS Secrets Manager
- Use HTTPS in production

---

## Future Improvements

- Add Load Balancer
- Add Domain + SSL
- Add Admin Dashboard
- Add CI/CD Pipeline
- Add Kubernetes (EKS)
- Add Monitoring (CloudWatch)

---

## Author

bhupensinghS21# ParkEasy - Project Documentation

## Overview
ParkEasy is a lightweight parking slot booking web application built as a cloud deployment project using AWS Free Tier services.

The purpose of this project is to demonstrate practical deployment using:

- PHP + Apache
- MySQL / AWS RDS
- Docker
- AWS EC2
- AWS ECR
- AWS ECS (Fargate)
- VPC Networking
- GitHub Version Control

---

## Business Use Case

Users can:

- Enter booking details
- Reserve parking slots
- Store booking data in database
- Admin can review bookings

---

## Architecture

User Browser  
↓  
PHP Apache App  
↓  
AWS RDS MySQL Database

Containerized Flow:

Docker Image  
↓  
Amazon ECR  
↓  
Amazon ECS Fargate Service

---

## Infrastructure Used

### AWS Services

- VPC
- Public / Private Subnets
- Security Groups
- EC2 Ubuntu Instance
- RDS MySQL
- ECR Repository
- ECS Cluster
- ECS Task Definition
- ECS Service

---

## Application Files

- index.php → Main booking form
- bookings.php → Booking records page
- Dockerfile → Container build file
- README.md → Project summary

---

## Deployment Steps Completed

1. Created AWS VPC
2. Created Subnets
3. Created Security Groups
4. Launched EC2 Ubuntu
5. Installed Apache + PHP
6. Created RDS MySQL
7. Connected PHP app to DB
8. Built Docker image
9. Created ECR repo
10. Pushed image to ECR
11. Created ECS cluster
12. Created ECS service

---

## Database

Database Name: parkeasydb

Table: bookings

Fields:

- id
- fullname
- vehicle_number
- slot_number
- booking_date
- created_at

---

## Security Notes

- Use IAM user, not root
- Restrict Security Group ports
- Store secrets in AWS Secrets Manager
- Use HTTPS in production

---

## Future Improvements

- Add Load Balancer
- Add Domain + SSL
- Add Admin Dashboard
- Add CI/CD Pipeline
- Add Kubernetes (EKS)
- Add Monitoring (CloudWatch)

---

## Author

bhupensinghS21
