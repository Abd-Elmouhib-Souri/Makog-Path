<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251117212249 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE kine DROP FOREIGN KEY FK_4CC38C4FBF396750');
        $this->addSql('DROP INDEX `primary` ON kine');
        $this->addSql('ALTER TABLE kine CHANGE id professional_id INT NOT NULL');
        $this->addSql('ALTER TABLE kine ADD CONSTRAINT FK_4CC38C4FDB77003 FOREIGN KEY (professional_id) REFERENCES professional (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE kine ADD PRIMARY KEY (professional_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE kine DROP FOREIGN KEY FK_4CC38C4FDB77003');
        $this->addSql('DROP INDEX `PRIMARY` ON kine');
        $this->addSql('ALTER TABLE kine CHANGE professional_id id INT NOT NULL');
        $this->addSql('ALTER TABLE kine ADD CONSTRAINT FK_4CC38C4FBF396750 FOREIGN KEY (id) REFERENCES professional (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE kine ADD PRIMARY KEY (id)');
    }
}
