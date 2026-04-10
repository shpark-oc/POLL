CREATE DATABASE IF NOT EXISTS POLL;
USE POLL;

CREATE TABLE IF NOT EXISTS feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visit_source VARCHAR(255),
    visit_source_other VARCHAR(255),
    interests TEXT,
    first_impression VARCHAR(255),
    ease_of_use VARCHAR(255),
    useful_content TEXT,
    desired_features TEXT,
    desired_features_other VARCHAR(255),
    recommendation_score INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
