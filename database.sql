-- Script SQL para criar o banco de dados da Biblioteca
-- Execute este arquivo no MySQL (phpMyAdmin, MySQL Workbench ou terminal)

-- Cria o banco de dados chamado "biblioteca"
CREATE DATABASE biblioteca;

-- Seleciona o banco de dados para uso
USE biblioteca;

-- Tabela de usuários do sistema
-- O campo email possui UNIQUE para impedir cadastros duplicados
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    senha VARCHAR(255)
);

-- Tabela de livros da biblioteca
CREATE TABLE livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    autor VARCHAR(100),
    status VARCHAR(20)
);
