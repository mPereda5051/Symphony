<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260226170215 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE calzado (id INT AUTO_INCREMENT NOT NULL, talla INT NOT NULL, precio DOUBLE PRECISION NOT NULL, color VARCHAR(50) NOT NULL, marca_id INT DEFAULT NULL, INDEX IDX_2953FC3081EF0041 (marca_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE camiseta (id INT AUTO_INCREMENT NOT NULL, talla INT NOT NULL, precio DOUBLE PRECISION NOT NULL, color VARCHAR(50) NOT NULL, marca_id INT NOT NULL, INDEX IDX_70BFDD5D81EF0041 (marca_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE marca (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE pantalon (id INT AUTO_INCREMENT NOT NULL, talla INT NOT NULL, precio DOUBLE PRECISION NOT NULL, color VARCHAR(50) NOT NULL, marca_id INT NOT NULL, INDEX IDX_5027B89881EF0041 (marca_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE persona (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(50) NOT NULL, fnac VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE calzado ADD CONSTRAINT FK_2953FC3081EF0041 FOREIGN KEY (marca_id) REFERENCES marca (id)');
        $this->addSql('ALTER TABLE camiseta ADD CONSTRAINT FK_70BFDD5D81EF0041 FOREIGN KEY (marca_id) REFERENCES marca (id)');
        $this->addSql('ALTER TABLE pantalon ADD CONSTRAINT FK_5027B89881EF0041 FOREIGN KEY (marca_id) REFERENCES marca (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE calzado DROP FOREIGN KEY FK_2953FC3081EF0041');
        $this->addSql('ALTER TABLE camiseta DROP FOREIGN KEY FK_70BFDD5D81EF0041');
        $this->addSql('ALTER TABLE pantalon DROP FOREIGN KEY FK_5027B89881EF0041');
        $this->addSql('DROP TABLE calzado');
        $this->addSql('DROP TABLE camiseta');
        $this->addSql('DROP TABLE marca');
        $this->addSql('DROP TABLE pantalon');
        $this->addSql('DROP TABLE persona');
    }
}
