CREATE TABLE Procedures (
  procedure_id integer AUTO_INCREMENT primary key not null,
  login_id VARCHAR(20) not null,
  recipe_id int UNSIGNED not null,
  CONSTRAINT fk_login_procedures_id FOREIGN KEY (login_id) REFERENCES recipe_app.Users(login_id),
  CONSTRAINT fk_recipe_procedures_id FOREIGN KEY (recipe_id, login_id) REFERENCES recipe_app.Recipes(recipe_id, login_id),
  step_number int UNSIGNED not null,
  procedure_recipe text not null,
  created_at DATETIME not null DEFAULT current_timestamp
) default character set = utf8mb4;
