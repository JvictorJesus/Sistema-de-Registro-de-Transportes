-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema SRT
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema SRT
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `SRT` DEFAULT CHARACTER SET utf8 ;
USE `SRT` ;

-- -----------------------------------------------------
-- Table `SRT`.`Endereco`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `SRT`.`Endereco` (
  `idEndereco` INT NOT NULL AUTO_INCREMENT,
  `CEP` VARCHAR(9) NOT NULL,
  `Logradouro` VARCHAR(150) NOT NULL,
  `Numero` VARCHAR(20) NOT NULL,
  `Complemento` VARCHAR(255) NULL DEFAULT NULL,
  `Bairro` VARCHAR(150) NOT NULL,
  `Cidade` VARCHAR(150) NOT NULL,
  `Estado` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`idEndereco`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `SRT`.`Veiculo`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `SRT`.`Veiculo` (
  `idVeiculo` INT NOT NULL AUTO_INCREMENT,
  `Placa` VARCHAR(7) NOT NULL,
  `Modelo` VARCHAR(45) NOT NULL,
  `Ativo` TINYINT NOT NULL DEFAULT 1,
  PRIMARY KEY (`idVeiculo`),
  UNIQUE INDEX `Placa_UNIQUE` (`Placa` ASC) )
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `SRT`.`Motorista`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `SRT`.`Motorista` (
  `idMotorista` INT NOT NULL AUTO_INCREMENT,
  `NomeCompleto` VARCHAR(255) NOT NULL,
  `CNH` CHAR(11) NOT NULL,
  `Telefone` CHAR(11) NOT NULL,
  `idEndereco` INT NOT NULL,
  `Ativo` TINYINT NOT NULL DEFAULT 1,
  `Senha` VARCHAR(255) NOT NULL,
  `idVeiculo` INT NOT NULL,
  PRIMARY KEY (`idMotorista`),
  UNIQUE INDEX `CNH_UNIQUE` (`CNH` ASC) ,
  UNIQUE INDEX `Telefone_UNIQUE` (`Telefone` ASC) ,
  UNIQUE INDEX `idVeiculo_UNIQUE` (`idVeiculo` ASC) ,
  INDEX `fk_Motorista_Endereco_idx` (`idEndereco` ASC) ,
  CONSTRAINT `fk_Motorista_Endereco`
    FOREIGN KEY (`idEndereco`)
    REFERENCES `SRT`.`Endereco` (`idEndereco`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Motorista_Veiculo`
    FOREIGN KEY (`idVeiculo`)
    REFERENCES `SRT`.`Veiculo` (`idVeiculo`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `SRT`.`Empresa`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `SRT`.`Empresa` (
  `idEmpresa` INT NOT NULL AUTO_INCREMENT,
  `RazaoSocial` VARCHAR(255) NOT NULL,
  `CNPJ` CHAR(14) NOT NULL,
  `Telefone` CHAR(11) NULL DEFAULT NULL,
  `idEndereco` INT NOT NULL,
  `Ativo` TINYINT NOT NULL DEFAULT 1,
  `Email` VARCHAR(155) NOT NULL,
  `Senha` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`idEmpresa`),
  UNIQUE INDEX `CNPJ_UNIQUE` (`CNPJ` ASC) ,
  UNIQUE INDEX `Email_UNIQUE` (`Email` ASC) ,
  INDEX `fk_Empresa_Endereco_idx` (`idEndereco` ASC) ,
  CONSTRAINT `fk_Empresa_Endereco`
    FOREIGN KEY (`idEndereco`)
    REFERENCES `SRT`.`Endereco` (`idEndereco`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `SRT`.`Solicitacao`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `SRT`.`Solicitacao` (
  `idSolicitacao` INT NOT NULL AUTO_INCREMENT,
  `DataColeta` DATE NOT NULL,
  `Material` VARCHAR(45) NOT NULL,
  `Peso` DECIMAL(12,3) NOT NULL,
  `EnderecoColeta` INT NOT NULL,
  `EnderecoEntrega` INT NOT NULL,
  `Telefone` VARCHAR(11) NOT NULL,
  `ValorInicial` DECIMAL(12,2) NOT NULL,
  `ValorFinal` DECIMAL(12,2) NULL DEFAULT NULL,
  `Ativo` TINYINT NOT NULL DEFAULT 1,
  `Status` INT NOT NULL DEFAULT 1,
  `idEmpresa` INT NOT NULL,
  `idMotorista` INT NULL DEFAULT NULL,
  PRIMARY KEY (`idSolicitacao`),
  INDEX `fk_Solicitacao_EnderecoColeta_idx` (`EnderecoColeta` ASC) ,
  INDEX `fk_Solicitacao_EnderecoEntrega_idx` (`EnderecoEntrega` ASC) ,
  INDEX `fk_Solicitacao_Empresa_idx` (`idEmpresa` ASC) ,
  INDEX `fk_Solicitacao_Motorista_idx` (`idMotorista` ASC) ,
  CONSTRAINT `fk_Solicitacao_EnderecoColeta`
    FOREIGN KEY (`EnderecoColeta`)
    REFERENCES `SRT`.`Endereco` (`idEndereco`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Solicitacao_EnderecoEntrega`
    FOREIGN KEY (`EnderecoEntrega`)
    REFERENCES `SRT`.`Endereco` (`idEndereco`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Solicitacao_Empresa`
    FOREIGN KEY (`idEmpresa`)
    REFERENCES `SRT`.`Empresa` (`idEmpresa`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Solicitacao_Motorista`
    FOREIGN KEY (`idMotorista`)
    REFERENCES `SRT`.`Motorista` (`idMotorista`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `SRT`.`Administrador`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `SRT`.`Administrador` (
  `idAdministrador` INT NOT NULL AUTO_INCREMENT,
  `NomeCompleto` VARCHAR(255) NOT NULL,
  `Email` VARCHAR(155) NOT NULL,
  `Ativo` TINYINT NOT NULL DEFAULT 1,
  `Senha` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`idAdministrador`),
  UNIQUE INDEX `Email_UNIQUE` (`Email` ASC) )
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
