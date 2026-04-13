<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251109114231 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE psychologues ADD title VARCHAR(20) DEFAULT NULL, ADD profile_picture VARCHAR(255) DEFAULT NULL, ADD specialty VARCHAR(100) NOT NULL, ADD experience LONGTEXT NOT NULL, ADD in_person_fee DOUBLE PRECISION NOT NULL, ADD online_fee DOUBLE PRECISION NOT NULL, ADD is_active TINYINT(1) NOT NULL, ADD updated_at DATETIME DEFAULT NULL, CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE address address VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE psychologues DROP title, DROP profile_picture, DROP specialty, DROP experience, DROP in_person_fee, DROP online_fee, DROP is_active, DROP updated_at, CHANGE id id INT NOT NULL, CHANGE address address VARCHAR(100) NOT NULL');
    }
}
