CREATE TABLE Users (
  id int not null auto_increment primary key,
  login_id VARCHAR(20) not null unique,
  password VARCHAR(255) not null,
  role 	VARCHAR(20) not null,
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp,
  updated_at DATETIME NOT NULL
) default character set = utf8mb4;
