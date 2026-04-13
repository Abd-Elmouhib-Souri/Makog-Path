<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251117201328 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE baby_sitters ADD title VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE dames_accompagnement ADD title VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE infirmier ADD title VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE baby_sitters DROP title');
        $this->addSql('ALTER TABLE dames_accompagnement DROP title');
        $this->addSql('ALTER TABLE infirmier DROP title');
    }
}
