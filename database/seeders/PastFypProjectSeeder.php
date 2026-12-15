<?php

namespace Database\Seeders;

use App\Models\PastFypProject;
use Illuminate\Database\Seeder;

class PastFypProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            // Machine learning / computer vision
            ['Leaf Disease Detection in Oil Palm Plantations Using Convolutional Neural Networks', 'A mobile application that captures leaf images and classifies oil palm diseases using a fine-tuned CNN model, achieving high accuracy on a field-collected dataset.', 'deep learning, cnn, agriculture, image classification', 2025, 'Dr. Ahmad Faizal bin Osman'],
            ['Real-Time Vehicle Number Plate Recognition for Campus Parking Using YOLOv8', 'Develops a camera-based ANPR system with YOLO detection and OCR for automatic campus parking entry logging.', 'computer vision, yolov, ocr, smart parking', 2024, 'Dr. Ahmad Faizal bin Osman'],
            ['Malaysian Sign Language Recognition from Video Using MediaPipe and LSTM', 'A sign language translator that recognises common Malaysian Sign Language gestures using hand landmarks and a sequence model.', 'human pose, lstm, sign language, accessibility', 2025, 'Dr. Ahmad Faizal bin Osman'],
            ['Cataract Screening from Fundus Images with Transfer Learning', 'Applies pre-trained CNN architectures to detect cataract severity levels from retinal fundus photographs.', 'medical imaging, transfer learning, classification, healthcare', 2023, 'Dr. Ahmad Faizal bin Osman'],
            ['Deepfake Detection in Short-Form Video Content', 'A pipeline combining frame-level artifacts detection and temporal consistency to flag manipulated video clips.', 'deepfake, neural networks, video forensics, misinformation', 2025, 'Dr. Ahmad Faizal bin Osman'],
            ['Handwritten Jawi Character Recognition Using Deep Learning', 'Recognises historical Jawi script from scanned manuscripts with a custom CNN and data augmentation.', 'ocr, jawi, manuscripts, cnn', 2022, 'Dr. Ahmad Faizal bin Osman'],

            // Cybersecurity
            ['Machine Learning-Based Network Intrusion Detection Using CICIDS2017 Dataset', 'Compares supervised classifiers for detecting network intrusions and deploys the best model in a live traffic monitor.', 'intrusion detection, machine learning, network security, cicids', 2024, 'Dr. Siti Aisyah binti Rahman'],
            ['Vulnerability Assessment of Student Web Portals: A Penetration Testing Approach', 'Performs structured penetration testing on campus web applications and produces a remediation report.', 'penetration testing, web security, owasp, vulnerability assessment', 2023, 'Dr. Siti Aisyah binti Rahman'],
            ['Secure Chat Application with End-to-End Encryption on Mobile Devices', 'Implements a mobile messaging app with Signal-protocol-style end-to-end encryption and key verification.', 'encryption, messaging, mobile security, signal protocol', 2025, 'Dr. Siti Aisyah binti Rahman'],
            ['Phishing Website Detection Using URL and Content Features', 'A browser extension that scores websites in real time using a gradient-boosted classifier trained on phishing datasets.', 'phishing, url analysis, browser extension, cybersecurity', 2022, 'Dr. Siti Aisyah binti Rahman'],
            ['IoT Device Hardening Framework for Smart Home Gateways', 'Proposes a layered security framework for consumer IoT gateways including firmware checks and traffic filtering.', 'iot security, smart home, hardening, gateway', 2024, 'Dr. Siti Aisyah binti Rahman'],
            ['Passwordless Authentication for Campus Services Using FIDO2', 'Designs and evaluates a FIDO2 WebAuthn login flow to replace password authentication for university services.', 'fido2, webauthn, authentication, passwordless', 2025, 'Dr. Siti Aisyah binti Rahman'],

            // IoT
            ['Smart Aquaponics Monitoring System with ESP32 and MQTT', 'Monitors water quality sensors in an aquaponics setup and pushes alerts to a dashboard via MQTT.', 'iot, esp32, mqtt, smart farming, sensors', 2024, 'Ts. Muhammad Hafiz bin Jamil'],
            ['Indoor Air Quality Monitoring and Alert System for Computer Labs', 'Deploys a network of CO2 and PM2.5 sensors with a live dashboard and threshold alerts for lab ventilation.', 'air quality, sensor network, monitoring, alerts', 2023, 'Ts. Muhammad Hafiz bin Jamil'],
            ['Smart Parking Availability System Using Ultrasonic Sensors and Mobile App', 'Detects parking bay occupancy with ultrasonic sensors and guides drivers via a mobile application.', 'smart parking, ultrasonic, mobile app, iot', 2022, 'Ts. Muhammad Hafiz bin Jamil'],
            ['Wearable Fall Detection for Elderly Care Using Accelerometer Data', 'A low-power wearable that detects falls and sends SMS notifications with location to caregivers.', 'wearable, fall detection, elderly care, accelerometer', 2025, 'Ts. Muhammad Hafiz bin Jamil'],
            ['Automated Plant Watering System with Soil Moisture Forecasting', 'Combines soil moisture sensing with simple forecasting to schedule irrigation for a campus greenhouse.', 'smart irrigation, soil moisture, automation, greenhouse', 2023, 'Ts. Muhammad Hafiz bin Jamil'],

            // Data analytics
            ['Student Academic Performance Prediction Using Educational Data Mining', 'Predicts at-risk students in programming courses using enrollment and LMS interaction data.', 'educational data mining, prediction, academic analytics, risk detection', 2024, 'Dr. Lim Wei Chong'],
            ['Sales Forecasting Dashboard for SME Retail with Prophet', 'Builds an interactive forecasting dashboard for a local retail chain using the Prophet time-series model.', 'time series, forecasting, dashboard, sme, retail', 2023, 'Dr. Lim Wei Chong'],
            ['Customer Churn Analysis for a Telco Using Machine Learning', 'Identifies churn drivers with supervised models and segments customers for retention campaigns.', 'churn, telco, segmentation, retention, classification', 2025, 'Dr. Lim Wei Chong'],
            ['Sentiment Analysis of Malaysian Restaurant Reviews on Social Media', 'Analyses bilingual Malay-English reviews with transformer-based sentiment models and visualises trends.', 'sentiment analysis, social media, nlp, reviews, malay english', 2022, 'Dr. Lim Wei Chong'],
            ['Traffic Flow Analysis and Congestion Prediction Using Intersection Sensors', 'Uses sensor counts and weather data to predict peak-hour congestion at a Melaka intersection.', 'traffic, congestion, prediction, smart city, sensors', 2024, 'Dr. Lim Wei Chong'],

            // Software engineering / web systems
            ['Web-Based Clinic Appointment Management System', 'A full-stack appointment booking system with role-based access, queue management and SMS reminders.', 'web development, appointment system, clinic, full stack', 2023, 'Ts. Nurul Huda binti Abdullah'],
            ['E-Commerce Platform for Local Handicraft Sellers', 'Multi-vendor e-commerce website with payment gateway integration and seller analytics.', 'e-commerce, web application, payment gateway, multi vendor', 2022, 'Ts. Nurul Huda binti Abdullah'],
            ['Hostel Maintenance Request Management System with SLA Tracking', 'Digitalises hostel maintenance requests with staff assignment and SLA breach reporting.', 'management system, web, hostel, maintenance, sla', 2024, 'Ts. Nurul Huda binti Abdullah'],
            ['Library Seat Reservation System with QR Code Check-In', 'Real-time seat availability with QR-based check-in and no-show auto-release for the campus library.', 'library system, qr code, reservation, web application', 2025, 'Ts. Nurul Huda binti Abdullah'],
            ['Agile Requirement Traceability Tool for Student Capstone Teams', 'A lightweight web tool that links user stories to commits and test cases for traceability reports.', 'agile, traceability, devops, software engineering, tool', 2023, 'Ts. Nurul Huda binti Abdullah'],

            // HCI / UX
            ['Usability Evaluation of Food Delivery Apps Among Elderly Users', 'Mixed-methods usability study of major food delivery apps with design recommendations for elderly users.', 'usability, elderly, food delivery, hci, evaluation', 2024, 'Dr. Farah Nadia binti Rosli'],
            ['Mobile Budgeting App Design for Young Adults Using Design Thinking', 'Designs and user-tests a budgeting app through iterative design thinking workshops with students.', 'mobile ux, design thinking, budgeting, prototyping', 2023, 'Dr. Farah Nadia binti Rosli'],
            ['Eye-Tracking Study of E-Learning Dashboard Layouts', 'Compares dashboard information layouts using eye-tracking metrics and comprehension recall tests.', 'eye tracking, e-learning, dashboard, hci, study', 2025, 'Dr. Farah Nadia binti Rosli'],
            ['Accessible Mobile Banking Interface for Visually Impaired Users', 'Evaluates screen-reader compatibility of banking apps and prototypes an improved accessible flow.', 'accessibility, mobile banking, screen reader, visual impairment', 2022, 'Dr. Farah Nadia binti Rosli'],
            ['Gamified Fitness App Engagement Study Among University Students', 'Tests whether gamification elements increase weekly activity in a prototype fitness tracker app.', 'gamification, fitness, engagement, hci, mobile app', 2024, 'Dr. Farah Nadia binti Rosli'],

            // Networks / cloud
            ['Software-Defined Network Traffic Monitoring Dashboard with Ryu Controller', 'Builds an SDN monitoring dashboard using the Ryu controller and OpenFlow statistics.', 'sdn, openflow, ryu, network monitoring', 2023, 'Ts. Gopal a/l Krishnan'],
            ['Hybrid Cloud File Sync Service for Campus Departments', 'Deploys a hybrid cloud file synchronisation service with failover between on-premise and public cloud.', 'hybrid cloud, file sync, deployment, failover', 2024, 'Ts. Gopal a/l Krishnan'],
            ['Comparative Performance Analysis of Wi-Fi 6 Access Points in Dense Classrooms', 'Benchmarks throughput and latency of Wi-Fi 6 APs under dense classroom conditions.', 'wifi 6, performance analysis, wireless, benchmarking', 2025, 'Ts. Gopal a/l Krishnan'],
            ['Containerised Microservice Deployment for University Web Services', 'Migrates a monolithic campus service to containerised microservices with orchestration and monitoring.', 'microservices, docker, kubernetes, devops, migration', 2022, 'Ts. Gopal a/l Krishnan'],
            ['Network Lab Automation for Configuration Testing Using Ansible', 'Automates repeatable router and switch configuration lab scenarios with Ansible playbooks.', 'network automation, ansible, configuration management, lab', 2024, 'Ts. Gopal a/l Krishnan'],

            // Fintech / blockchain
            ['Blockchain-Based Halal Product Traceability for Supply Chains', 'A permissioned blockchain prototype that traces halal-certified products from farm to retail.', 'blockchain, halal, traceability, supply chain, hyperledger', 2024, 'Dr. Zulkifli bin Ahmad Tarmizi'],
            ['Smart Contract-Based Crowdfunding Platform with Milestone Escrow', 'Decentralised crowdfunding where funds release on verified project milestones via smart contracts.', 'smart contracts, crowdfunding, escrow, dapp, ethereum', 2025, 'Dr. Zulkifli bin Ahmad Tarmizi'],
            ['Credit Card Fraud Detection with Imbalanced Data Techniques', 'Applies SMOTE and cost-sensitive learning to detect fraudulent card transactions with realistic evaluation.', 'fraud detection, imbalanced data, smote, fintech, machine learning', 2023, 'Dr. Zulkifli bin Ahmad Tarmizi'],
            ['E-Wallet Security Perception and Usage Among UiTM Students', 'Survey-based study of trust factors influencing e-wallet adoption among university students.', 'e-wallet, security perception, adoption, survey, fintech', 2022, 'Dr. Zulkifli bin Ahmad Tarmizi'],
        ];

        foreach ($projects as $p) {
            PastFypProject::create([
                'title' => $p[0],
                'abstract' => $p[1],
                'keywords' => $p[2],
                'year' => $p[3],
                'supervisor_name' => $p[4],
            ]);
        }
    }
}
