<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260612064816 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE formation (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, intitule VARCHAR(255) NOT NULL, logo VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE iut (id INT AUTO_INCREMENT NOT NULL, ville VARCHAR(255) NOT NULL, logo VARCHAR(255) NOT NULL, universite_id INT DEFAULT NULL, INDEX IDX_BD67112B2A52F05F (universite_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE iutformation (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE iutformation_iut (iutformation_id INT NOT NULL, iut_id INT NOT NULL, INDEX IDX_CBDAA2A8DECB7410 (iutformation_id), INDEX IDX_CBDAA2A8D256BB67 (iut_id), PRIMARY KEY (iutformation_id, iut_id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE iutformation_formation (iutformation_id INT NOT NULL, formation_id INT NOT NULL, INDEX IDX_3067B7A8DECB7410 (iutformation_id), INDEX IDX_3067B7A85200282E (formation_id), PRIMARY KEY (iutformation_id, formation_id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE login (id INT AUTO_INCREMENT NOT NULL, login LONGTEXT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE motde_passe (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE universite (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, logo VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('ALTER TABLE iut ADD CONSTRAINT FK_BD67112B2A52F05F FOREIGN KEY (universite_id) REFERENCES universite (id)');
        $this->addSql('ALTER TABLE iutformation_iut ADD CONSTRAINT FK_CBDAA2A8DECB7410 FOREIGN KEY (iutformation_id) REFERENCES iutformation (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE iutformation_iut ADD CONSTRAINT FK_CBDAA2A8D256BB67 FOREIGN KEY (iut_id) REFERENCES iut (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE iutformation_formation ADD CONSTRAINT FK_3067B7A8DECB7410 FOREIGN KEY (iutformation_id) REFERENCES iutformation (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE iutformation_formation ADD CONSTRAINT FK_3067B7A85200282E FOREIGN KEY (formation_id) REFERENCES formation (id) ON DELETE CASCADE');
        $this->addSql('DROP TABLE Connexion');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE Connexion (Login VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, Password VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_0900_ai_ci`, PRIMARY KEY (Login)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_0900_ai_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE iut DROP FOREIGN KEY FK_BD67112B2A52F05F');
        $this->addSql('ALTER TABLE iutformation_iut DROP FOREIGN KEY FK_CBDAA2A8DECB7410');
        $this->addSql('ALTER TABLE iutformation_iut DROP FOREIGN KEY FK_CBDAA2A8D256BB67');
        $this->addSql('ALTER TABLE iutformation_formation DROP FOREIGN KEY FK_3067B7A8DECB7410');
        $this->addSql('ALTER TABLE iutformation_formation DROP FOREIGN KEY FK_3067B7A85200282E');
        $this->addSql('DROP TABLE formation');
        $this->addSql('DROP TABLE iut');
        $this->addSql('DROP TABLE iutformation');
        $this->addSql('DROP TABLE iutformation_iut');
        $this->addSql('DROP TABLE iutformation_formation');
        $this->addSql('DROP TABLE login');
        $this->addSql('DROP TABLE motde_passe');
        $this->addSql('DROP TABLE universite');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
