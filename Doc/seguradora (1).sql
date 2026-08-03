-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09/07/2026 às 13:55
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `seguradora`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `automovel`
--

CREATE TABLE `automovel` (
  `COD` int(4) NOT NULL,
  `PLACA` varchar(7) NOT NULL,
  `FABRICANTE` varchar(50) NOT NULL,
  `RENAVAM` varchar(20) NOT NULL,
  `ANO` int(4) NOT NULL,
  `MODELO` varchar(100) NOT NULL,
  `FK_CLIENTE_COD` int(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `cliente`
--

CREATE TABLE `cliente` (
  `COD` int(3) NOT NULL,
  `NOME` varchar(50) NOT NULL,
  `RG` varchar(20) NOT NULL,
  `CPF` varchar(11) NOT NULL,
  `TELEFONE` varchar(11) NOT NULL,
  `FK_ENDERECO_ENDERECO_PK` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `endereco`
--

CREATE TABLE `endereco` (
  `ENDERECO_PK` int(11) NOT NULL,
  `LOGRADOURO` varchar(100) NOT NULL,
  `BAIRRO` varchar(50) NOT NULL,
  `LOCALIDADE` varchar(50) NOT NULL,
  `UF` varchar(2) NOT NULL,
  `CEP` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `ocorrencias`
--

CREATE TABLE `ocorrencias` (
  `COD` int(4) NOT NULL,
  `DATA` date NOT NULL,
  `HORARIO` time NOT NULL,
  `LOCAL` varchar(50) NOT NULL,
  `DESCRICAO` varchar(255) NOT NULL,
  `FK_AUTOMOVEL_COD` int(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `automovel`
--
ALTER TABLE `automovel`
  ADD PRIMARY KEY (`COD`),
  ADD KEY `FK_AUTOMOVEL_2` (`FK_CLIENTE_COD`);

--
-- Índices de tabela `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`COD`),
  ADD UNIQUE KEY `CPF` (`CPF`),
  ADD KEY `FK_CLIENTE_2` (`FK_ENDERECO_ENDERECO_PK`);

--
-- Índices de tabela `endereco`
--
ALTER TABLE `endereco`
  ADD PRIMARY KEY (`ENDERECO_PK`);

--
-- Índices de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  ADD PRIMARY KEY (`COD`),
  ADD KEY `FK_OCORRENCIAS_2` (`FK_AUTOMOVEL_COD`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `automovel`
--
ALTER TABLE `automovel`
  MODIFY `COD` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `cliente`
--
ALTER TABLE `cliente`
  MODIFY `COD` int(3) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `endereco`
--
ALTER TABLE `endereco`
  MODIFY `ENDERECO_PK` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  MODIFY `COD` int(4) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `automovel`
--
ALTER TABLE `automovel`
  ADD CONSTRAINT `FK_AUTOMOVEL_2` FOREIGN KEY (`FK_CLIENTE_COD`) REFERENCES `cliente` (`COD`);

--
-- Restrições para tabelas `cliente`
--
ALTER TABLE `cliente`
  ADD CONSTRAINT `FK_CLIENTE_2` FOREIGN KEY (`FK_ENDERECO_ENDERECO_PK`) REFERENCES `endereco` (`ENDERECO_PK`) ON DELETE NO ACTION;

--
-- Restrições para tabelas `ocorrencias`
--
ALTER TABLE `ocorrencias`
  ADD CONSTRAINT `FK_OCORRENCIAS_2` FOREIGN KEY (`FK_AUTOMOVEL_COD`) REFERENCES `automovel` (`COD`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
