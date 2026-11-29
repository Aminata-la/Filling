CREATE DATABASE EcoleDB;
GO

USE EcoleDB;
GO

CREATE TABLE Etudiant (
  id INT IDENTITY(1,1) PRIMARY KEY,
  nom NVARCHAR(100) NOT NULL,
  prenom NVARCHAR(100) NOT NULL,
  dateNaissance DATE NOT NULL,
  age INT NOT NULL,
  filiere NVARCHAR(50) NOT NULL
);
GO

INSERT INTO Etudiant (nom, prenom, dateNaissance, age, filiere) VALUES
  (N'KONE', N'Ali', '2002-10-20', 24, N'AP'),
  (N'DIALLO', N'Aïcha', '2000-05-20', 26, N'IG');
GO

-- Pour visualiser ta table tout de suite dans SSMS :
SELECT * FROM Etudiant;
GO