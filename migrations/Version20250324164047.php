<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250324164047 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table utilisateur et mise à jour de la colonne slug dans biens';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, prenom VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('UPDATE biens SET slug = \'\' WHERE slug IS NULL');
        $this->addSql('ALTER TABLE biens CHANGE slug slug VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('ALTER TABLE biens CHANGE slug slug VARCHAR(255) DEFAULT NULL');
    }
}