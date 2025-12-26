CREATE TABLE IF NOT EXISTS members(
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name varchar(100) NOT NULL,
    email varchar(100) NOT NULL
);
CREATE TABLE IF NOT EXISTS Projets(
    id INT PRIMARY KEY AUTO_INCREMENT,
    Projet_name varchar(100) NOT NULL,
    projet_type enum("long_projet","short_projet") NOT NULL,
    member_id INT,
    FOREIGN KEY (member_id) references members(id)
);
CREATE TABLE IF NOT EXISTS Activities(
    activity_id INT PRIMARY KEY AUTO_INCREMENT,
    activity_name  varchar(250) NOT NULL,
    Projet_id INT,
    foreign key (projet_id) references Projets(id)
);


--@block
INSERT INTO members (full_name, email)
VALUES
('khalid boutuil', 'khalid@gmail.com'),
('walid boutuil', 'walid@gmail.com'),
('larbi boutuil', 'larbi@gmail.com');

--@block
INSERT INTO Projets (projet_name, projet_type, member_id)
VALUES
('mimir', 'long_projet', 1),
('bankly', 'short_projet', 3),
('bankly_v2', 'long_projet', 2);

--@block
INSERT INTO Activities (activity_name, projet_id)
VALUES
('design database schema', 1),
('create api endpoints', 1),
('setup CI/CD pipeline', 2),
('write unit tests', 3);


--@block
select * FROM Projets

