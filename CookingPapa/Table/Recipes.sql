CREATE TABLE Recipes (
  recipe_id int UNSIGNED AUTO_INCREMENT not null,
  login_id VARCHAR(20) not null,
  primary key (recipe_id, login_id),
  FOREIGN KEY (login_id) REFERENCES recipe_app.Users(login_id),
  recipe_name varchar(256) not null,
  calories DECIMAL(5,1) DEFAULT NULL,
  protein DECIMAL(5,1) DEFAULT NULL,
  fat DECIMAL(5,1) DEFAULT NULL,
  cooking_time integer DEFAULT NULL,
  memo text DEFAULT NULL,
  created_at DATETIME not null DEFAULT current_timestamp
) default character set = utf8mb4;
