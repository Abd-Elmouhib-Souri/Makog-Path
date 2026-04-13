<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250821222957 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE infirmier CHANGE id id INT NOT NULL, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE email email VARCHAR(100) NOT NULL, CHANGE telephone telephone VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE professional DROP FOREIGN KEY FK_B3B573AAC2BE0752');
        $this->addSql('DROP INDEX UNIQ_B3B573AAC2BE0752 ON professional');
        $this->addSql('ALTER TABLE professional DROP infirmier_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE professional ADD infirmier_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE professional ADD CONSTRAINT FK_B3B573AAC2BE0752 FOREIGN KEY (infirmier_id) REFERENCES infirmier (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B3B573AAC2BE0752 ON professional (infirmier_id)');
        $this->addSql('ALTER TABLE infirmier CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) NOT NULL, CHANGE telephone telephone VARCHAR(50) NOT NULL');
    }
}
