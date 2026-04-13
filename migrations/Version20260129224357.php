<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260129224357 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation ADD professional_name VARCHAR(255) DEFAULT NULL, ADD professional_id INT DEFAULT NULL, ADD service_id VARCHAR(255) DEFAULT NULL, ADD status VARCHAR(50) NOT NULL, ADD created_at DATETIME NOT NULL, ADD updated_at DATETIME DEFAULT NULL, CHANGE selected_date selected_date DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation DROP professional_name, DROP professional_id, DROP service_id, DROP status, DROP created_at, DROP updated_at, CHANGE selected_date selected_date DATE NOT NULL');
    }
}
