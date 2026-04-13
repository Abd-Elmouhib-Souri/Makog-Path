<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251113122747 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE psychologues ADD in_person_price NUMERIC(10, 2) DEFAULT NULL, ADD online_price NUMERIC(10, 2) DEFAULT NULL, DROP email, DROP telephone, DROP title, DROP specialty, DROP experience, DROP in_person_fee, DROP online_fee, DROP is_active, CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE address address VARCHAR(255) DEFAULT NULL, CHANGE profile_picture photo_filename VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE psychologues ADD email VARCHAR(100) NOT NULL, ADD telephone VARCHAR(20) NOT NULL, ADD title VARCHAR(20) DEFAULT NULL, ADD specialty VARCHAR(100) NOT NULL, ADD experience LONGTEXT NOT NULL, ADD in_person_fee DOUBLE PRECISION NOT NULL, ADD online_fee DOUBLE PRECISION NOT NULL, ADD is_active TINYINT(1) NOT NULL, DROP in_person_price, DROP online_price, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE address address VARCHAR(255) NOT NULL, CHANGE photo_filename profile_picture VARCHAR(255) DEFAULT NULL');
    }
}
