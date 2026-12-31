\c database;


CREATE TABLE Locations (
    idL INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    Adresse VARCHAR(100),
    Description VARCHAR(100)
);

Create type etat_device as ENUM(
    'active',
    'inactive',
    'maintenance'
);

Create table Devices (
idD int GENERATED ALWAYS as IDENTITY PRIMARY key,
NumeroSerie Varchar(50) unique not null,
Nom VARCHAR(50) NOT NULL,
etat etat_device,
idLocations INT NOT NULL,
CONSTRAINT FkLocations
FOREIGN KEY (idLocations) REFERENCES Locations(idL)
ON DELETE CASCADE
);

CREATE TABLE Groupes (
    IdGroups INT GENERATED ALWAYS as IDENTITY PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    Description VARCHAR(255)
);


CREATE TABLE users (
    id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);


CREATE TABLE DevicesGroupLink (
    IdDevGroupLink INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    idDevicesLink INT  NOT NULL,
    idGroupsLink INT  NOT NULL,

    CONSTRAINT FkIdDevices
        FOREIGN KEY (idDevicesLink)
        REFERENCES Devices(idD)
        ON DELETE CASCADE,

    CONSTRAINT FkIdGroups
        FOREIGN KEY (idGroupsLink)
        REFERENCES Groupes(IdGroups)
        ON DELETE CASCADE
);





INSERT INTO Locations (Nom, Adresse, Description) VALUES
('Casablanca Headquarters', '12 Zerktouni Boulevard, Casablanca', 'Administrative offices'),
('Tangier Warehouse', 'Free Zone, Tangier', 'Storage and cold room'),
('Kenitra Factory', 'Industrial Zone, Kenitra', 'Production site'),
('Rabat Data Center', 'Technopolis, Rabat', 'Server room'),
('Marrakech Agency', 'Gueliz District, Marrakech', 'Commercial agency'),
('Agadir Agency', 'Talborjt District, Agadir', 'Agency under construction'),
('Fes Office', 'Atlas District, Fes', 'Regional office'),
('Oujda Warehouse', 'Industrial Zone, Oujda', 'Equipment storage'),
('Mohammedia Factory', 'Industrial Zone, Mohammedia', 'Manufacturing site'),
('Tetouan Agency', 'City Center, Tetouan', 'Customer service office'),
('Safi Plant', 'Industrial Zone, Safi', 'Production facility');


INSERT INTO Devices (NumeroSerie, Nom, etat, idLocations) VALUES
('DEV-001', 'Roof Weather Station', 'active', 1),
('DEV-002', 'Room A Thermostat', 'active', 1),
('DEV-003', 'Air Quality Monitor', 'active', 1),
('DEV-004', 'Electricity Meter', 'active', 1),
('DEV-005', 'Cold Room Controller', 'active', 2),
('DEV-006', 'Warehouse Monitor', 'maintenance', 2),
('DEV-007', 'Vibration Analyzer', 'active', 3),
('DEV-008', 'Motor Controller', 'active', 3),
('DEV-009', 'Hydraulic Controller', 'active', 3),
('DEV-010', 'Furnace Controller', 'inactive', 3),
('DEV-011', 'Server Rack Monitor', 'active', 4),
('DEV-012', 'Network Gateway', 'inactive', 5),
('DEV-013', 'Fes Temperature Monitor', 'active', 7),
('DEV-014', 'Oujda Humidity Monitor', 'active', 8),
('DEV-015', 'Mohammedia Energy Meter', 'maintenance', 9),
('DEV-016', 'Tetouan Air Monitor', 'active', 10),
('DEV-017', 'Safi Pressure Controller', 'inactive', 11);




INSERT INTO Groupes (Nom, Description) VALUES
('Climate Monitoring', 'Temperature, humidity and air quality'),
('Critical Equipment', 'Equipment requiring priority monitoring'),
('Production', 'Production line equipment'),
('Energy', 'Electricity consumption monitoring'),
('Pilot Project', 'Group reserved for future tests'),
('Fes Monitoring', 'Monitoring equipment in Fes'),
('Oujda Monitoring', 'Monitoring equipment in Oujda'),
('Energy Management', 'Energy monitoring and management'),
('Air Quality', 'Air quality monitoring'),
('Pressure Control', 'Pressure monitoring equipment');

INSERT INTO DevicesGroupLink (idDevicesLink, idGroupsLink) VALUES
(1, 1),
(2, 1),
(3, 1),
(5, 1),
(6, 1),
(11, 1),
(5, 2),
(8, 2),
(9, 2),
(11, 2),
(7, 3),
(8, 3),
(9, 3),
(10, 3),
(4, 4),
(8, 4),
(13, 6),
(14, 7),
(15, 8),
(16, 9),
(17, 10);