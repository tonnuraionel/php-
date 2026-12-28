CREATE TABLE Materials (
  material_id integer AUTO_INCREMENT primary key not null,
  login_id VARCHAR(20) not null,
  recipe_id int UNSIGNED not null,
  CONSTRAINT fk_login_material_id FOREIGN KEY (login_id) REFERENCES recipe_app.Users(login_id),
  CONSTRAINT fk_recipe_material_id FOREIGN KEY (recipe_id, login_id) REFERENCES recipe_app.Recipes(recipe_id, login_id),
  material_name varchar(50) not null,
  material_number int not null,
  quantity varchar(20) not null,
  created_at DATETIME not null DEFAULT current_timestamp
) default character set = utf8mb4;
