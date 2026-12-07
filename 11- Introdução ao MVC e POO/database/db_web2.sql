-- ============================================================
-- LWEB2 - Laboratório 12 - Minhas Leituras
--
-- Usuários de teste (senha de ambos: 12345678)
--   ana@teste.com
--   bruno@teste.com
-- ============================================================

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS db_web2;
CREATE DATABASE db_web2
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_general_ci;

USE db_web2;

CREATE TABLE `usuarios` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `nome`          VARCHAR(255) NOT NULL,
    `email`         VARCHAR(255) NOT NULL UNIQUE,
    `senha`         VARCHAR(255) NOT NULL,          -- hash gerado por password_hash()
    `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `leituras` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id`    INT NOT NULL,                   -- dono do registro
    `titulo`        VARCHAR(150) NOT NULL,
    `autor`         VARCHAR(100) NOT NULL,
    `lido`          TINYINT(1) NOT NULL DEFAULT 0,  -- 0 = não lido, 1 = lido
    `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`)
);

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`) VALUES
(1, 'Ana Souza',    'ana@teste.com',   '$2y$12$ufHBTIkhALEKLcNYYQSVa.0zqGnk3JycriUDbOB7PjFmd6YKTIGFO'),
(2, 'Bruno Lima',   'bruno@teste.com', '$2y$12$/tTRhBWYOLh8ODzZven5VOU8Pf.z6HV2Zb3WQRjSI.MwC30fEV66a');

INSERT INTO `leituras` (`usuario_id`, `titulo`, `autor`, `lido`) VALUES
(1, 'Dom Casmurro',               'Machado de Assis',      1),
(1, 'Vidas Secas',                'Graciliano Ramos',      0),
(1, 'O Cortiço',                  'Aluísio Azevedo',       0),
(2, 'A Hora da Estrela',          'Clarice Lispector',     0),
(2, 'Grande Sertão: Veredas',     'João Guimarães Rosa',   1),
(2, 'Capitães da Areia',          'Jorge Amado',           0);
