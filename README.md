# JewelCart – ELK-Based SOC Monitoring Lab

A hands-on cybersecurity project demonstrating Security Operations Center (SOC) monitoring, centralized log collection, security event analysis, failed login detection, and automated alert notifications using the ELK Stack.

## Project Overview

JewelCart is a PHP and MySQL-based jewelry shopping web application developed as part of a cybersecurity lab project.

The application generates activity logs when users perform different actions. These logs are collected and forwarded to a centralized ELK monitoring environment for security analysis.

The main objective of this project is to understand how a SOC Analyst can monitor application activity, identify suspicious login attempts, investigate security events, and receive alerts.

## Project Objectives

- Build a PHP and MySQL-based web application.
- Generate application activity logs in JSON format.
- Collect and forward logs using rsyslog.
- Process logs using Logstash.
- Store and index events in Elasticsearch.
- Monitor and analyze security events using Kibana.
- Detect failed login attempts.
- Send automated security notifications through Discord.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Web application development |
| MySQL / MariaDB | Database management |
| Apache | Web server |
| Linux | Application and log environment |
| rsyslog | Log forwarding |
| Logstash | Log processing |
| Elasticsearch | Log storage and indexing |
| Kibana | Security monitoring and visualization |
| Discord Webhook | Alert notifications |

## Project Architecture

```text
       JewelCart Web Application
             (PHP + MySQL)
                    |
                    v
        Application Activity Logs
               (JSON)
                    |
                    v
                 rsyslog
                    |
                    v
                 Logstash
                    |
                    v
              Elasticsearch
                    |
                    v
                  Kibana
                    |
                    v
          Failed Login Detection
                    |
                    v
           Discord Notification
```

## Application Features

- User registration and login.
- User logout and session management.
- Jewelry product listing and product details.
- Shopping cart functionality.
- Checkout and order management.
- User order history.
- Admin dashboard.
- Product management.
- Application activity logging.

## Log Collection and Monitoring

The JewelCart application generates activity logs in JSON format.

**Log file location:**

```text
/var/www/html/jewelcart/logs/activity.log
```

The logs are forwarded from the Linux environment to the centralized monitoring system using rsyslog.

Logstash processes the incoming events and sends them to Elasticsearch, where they are indexed and made available for analysis through Kibana.

## Security Events

The application records different types of activity events, including:

| Event Type | Description |
|---|---|
| LOGIN_SUCCESS | Successful user login |
| LOGIN_FAILED | Failed login attempt |
| REGISTER | New user registration |
| LOGOUT | User logout |
| HOME_VIEW | Home page access |
| PRODUCT_LIST_VIEW | Product listing access |
| ELK_TEST | Test event for log monitoring |

Each log entry contains relevant information such as:

- Timestamp
- Event type
- User ID
- Username
- IP address
- Request URI
- Event details

## Failed Login Detection

A Kibana alert rule is configured to monitor failed login events.

**Detection condition:**

```text
jewelcart.event_type.keyword : "LOGIN_FAILED"
```

**Alert configuration:**

- Data view: `jewelcart-events-*`
- Event field: `jewelcart.event_type.keyword`
- Evaluation window: Last 5 minutes
- Check interval: Every 1 minute
- Notification channel: Discord Webhook

When a failed login event matches the configured rule, a security notification is sent to Discord.

## Discord Alert Notification

Discord Webhook integration is configured to receive security notifications from the monitoring environment.

This integration demonstrates how a SOC monitoring system can notify analysts about detected security events.

## Screenshots

### 1. JewelCart Web Application

**Homepage**

![JewelCart Homepage](JewelCart-ELK-SOC-Lab/01-website/jewelcart-homepage.png)

**Product Listing**

![Product Listing](JewelCart-ELK-SOC-Lab/01-website/product-listing.png)

**Login Page**

![Login Page](JewelCart-ELK-SOC-Lab/01-website/login-page.png)

**Registration Page**

![Registration Page](JewelCart-ELK-SOC-Lab/01-website/register-page.png)

**Shopping Cart**

![Shopping Cart](JewelCart-ELK-SOC-Lab/01-website/shopping-cart.png)

### 2. ELK Stack Monitoring

**Kibana Discover Search**

![Kibana Discover Search](JewelCart-ELK-SOC-Lab/02-elk-monitoring/kibana-discover-search.png)

**Kibana Event Logs**

![Kibana Event Logs](JewelCart-ELK-SOC-Lab/02-elk-monitoring/kibana-event-logs.png)

### 3. Failed Login Detection

**Failed Login Events**

![Failed Login Count](JewelCart-ELK-SOC-Lab/03-failed-login-detection/failed-login-count.png)

**Failed Login Rule Configuration**

![Failed Login Rule Configuration](JewelCart-ELK-SOC-Lab/03-failed-login-detection/failed-login-rule-config.png)

**Failed Login Alerts List**

![Failed Login Alerts](JewelCart-ELK-SOC-Lab/03-failed-login-detection/failed-login-alerts-list.png)

**Failed Login Rule Details**

![Failed Login Rule Details](JewelCart-ELK-SOC-Lab/03-failed-login-detection/failed-login-rule-details.png)

### 4. Discord Alert Notifications

**Discord Failed Login Alert**

![Discord Failed Login Alert](JewelCart-ELK-SOC-Lab/04-discord-alert/04-Discord-Failed-Login-Alerts.png)

**Discord Alert History**

![Discord Alert History](JewelCart-ELK-SOC-Lab/04-discord-alert/05-Discord-Alert-History.png)

## Repository Structure

```text
JewelCart-ELK-SOC-Lab/
│
├── admin/
├── assets/
├── database/
├── logs/
├── partials/
│
├── JewelCart-ELK-SOC-Lab/
│   ├── 01-website/
│   │   ├── jewelcart-homepage.png
│   │   ├── login-page.png
│   │   ├── product-listing.png
│   │   ├── register-page.png
│   │   └── shopping-cart.png
│   │
│   ├── 02-elk-monitoring/
│   │   ├── kibana-discover-search.png
│   │   └── kibana-event-logs.png
│   │
│   ├── 03-failed-login-detection/
│   │   ├── failed-login-count.png
│   │   ├── failed-login-rule-config.png
│   │   ├── failed-login-alerts-list.png
│   │   └── failed-login-rule-details.png
│   │
│   └── 04-discord-alert/
│       ├── 04-Discord-Failed-Login-Alerts.png
│       └── 05-Discord-Alert-History.png
│
├── .gitignore
├── .htaccess
├── README.md
├── cart.php
├── checkout.php
├── functions.php
├── index.php
├── login.php
├── logout.php
├── order.php
├── orders.php
├── product.php
├── products.php
├── register.php
└── search.php
```

## Key Learning Outcomes

Through this project, I gained practical experience in:

- Understanding application-level security monitoring.
- Generating and analyzing application activity logs.
- Centralized log collection and forwarding.
- Working with the ELK Stack.
- Monitoring security events using Kibana.
- Configuring failed login alerts.
- Integrating Discord for security notifications.
- Understanding basic SOC monitoring workflows.

## Future Improvements

- Configure threshold-based detection for multiple failed login attempts.
- Develop additional security monitoring rules.
- Improve dashboards for security event analysis.
- Add more automated alerting capabilities.

## Security Note

This project is intended for educational and cybersecurity lab purposes.

Sensitive configuration files, database credentials, webhook URLs, and private information should not be uploaded to the public repository.

## Author

**Anjitha VK**

B.Tech Computer Science and Engineering Graduate

Aspiring SOC Analyst L1

GitHub: [anjithavk823](https://github.com/anjithavk823)

Project Repository: [JewelCart-ELK-SOC-Lab](https://github.com/anjithavk823/JewelCart-ELK-SOC-Lab)
