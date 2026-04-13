<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250706182959 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE psychologues (id INT NOT NULL, nom VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL, telephone VARCHAR(20) NOT NULL, address VARCHAR(100) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE resevation (cin INT NOT NULL, name VARCHAR(30) NOT NULL, family_name VARCHAR(30) NOT NULL, telf INT NOT NULL, email VARCHAR(100) NOT NULL, PRIMARY KEY(cin)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE professional CHANGE specialties specialties JSON NOT NULL, CHANGE education education JSON NOT NULL, CHANGE experience experience JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE psychologues');
        $this->addSql('DROP TABLE resevation');
        $this->addSql('ALTER TABLE professional CHANGE specialties specialties VARCHAR(255) NOT NULL, CHANGE education education VARCHAR(255) NOT NULL, CHANGE experience experience VARCHAR(255) NOT NULL');
    }
}
