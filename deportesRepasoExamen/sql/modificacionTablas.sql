-- Adrián Risco Sánchez

-- MODIFICACIÓN DE TABLA deportes

-- Lo ponemos a NULL para que no salte error
ALTER TABLE deportes ADD COLUMN imagen VARCHAR(100) NULL

-- Y ahora con el CRUD de deportes meteremos las imagenes en los deportes que no tengan imagen.

-- También se podría hacer directamente por sql así:
UPDATE deportes SET imagen='futbol.png' WHERE idDeporte=1;