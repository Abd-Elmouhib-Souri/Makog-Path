<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251115182133 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE baby_sitters ADD address VARCHAR(500) DEFAULT NULL, ADD in_person_price NUMERIC(10, 2) DEFAULT NULL, ADD is_active TINYINT(1) DEFAULT 1 NOT NULL, ADD slug VARCHAR(255) NOT NULL, ADD photo_filename VARCHAR(255) DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) DEFAULT NULL, CHANGE telephone telephone VARCHAR(50) DEFAULT NULL, CHANGE formation_secourisme formation_secourisme TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE baby_sitters ADD CONSTRAINT FK_AB9FEA70BF396750 FOREIGN KEY (id) REFERENCES professional (id) ON DELETE CASCADE');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_AB9FEA70989D9B62 ON baby_sitters (slug)');
        $this->addSql('ALTER TABLE dames_accompagnement ADD address VARCHAR(500) DEFAULT NULL, ADD in_person_price NUMERIC(10, 2) DEFAULT NULL, ADD is_active TINYINT(1) DEFAULT 1 NOT NULL, ADD slug VARCHAR(255) NOT NULL, ADD photo_filename VARCHAR(255) DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) DEFAULT NULL, CHANGE telephone telephone VARCHAR(50) DEFAULT NULL, CHANGE aide_mobilite aide_mobilite TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE dames_accompagnement ADD CONSTRAINT FK_9D4DDF4CBF396750 FOREIGN KEY (id) REFERENCES professional (id) ON DELETE CASCADE');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9D4DDF4C989D9B62 ON dames_accompagnement (slug)');
        $this->addSql('ALTER TABLE infirmier ADD address VARCHAR(500) DEFAULT NULL, ADD in_person_price NUMERIC(10, 2) DEFAULT NULL, ADD online_price NUMERIC(10, 2) DEFAULT NULL, ADD is_active TINYINT(1) DEFAULT 1 NOT NULL, ADD slug VARCHAR(255) NOT NULL, ADD photo_filename VARCHAR(255) DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) DEFAULT NULL, CHANGE telephone telephone VARCHAR(50) DEFAULT NULL, CHANGE experience experience LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE infirmier ADD CONSTRAINT FK_BFEC55B9BF396750 FOREIGN KEY (id) REFERENCES professional (id) ON DELETE CASCADE');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_BFEC55B9989D9B62 ON infirmier (slug)');
        $this->addSql('ALTER TABLE kine ADD address VARCHAR(500) DEFAULT NULL, ADD in_person_price NUMERIC(10, 2) DEFAULT NULL, ADD online_price NUMERIC(10, 2) DEFAULT NULL, ADD experience LONGTEXT DEFAULT NULL, ADD is_active TINYINT(1) DEFAULT 1 NOT NULL, ADD slug VARCHAR(255) NOT NULL, ADD photo_filename VARCHAR(255) DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) DEFAULT NULL, CHANGE telephone telephone VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE kine ADD CONSTRAINT FK_4CC38C4FBF396750 FOREIGN KEY (id) REFERENCES professional (id) ON DELETE CASCADE');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4CC38C4F989D9B62 ON kine (slug)');
        $this->addSql('ALTER TABLE professional ADD slug VARCHAR(255) NOT NULL, ADD is_active TINYINT(1) DEFAULT 1 NOT NULL, ADD updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE address address VARCHAR(500) DEFAULT NULL, CHANGE in_person_price in_person_price NUMERIC(10, 2) DEFAULT NULL, CHANGE online_price online_price NUMERIC(10, 2) DEFAULT NULL, CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B3B573AA989D9B62 ON professional (slug)');
        $this->addSql('ALTER TABLE psychologues ADD in_person_price NUMERIC(10, 2) DEFAULT NULL, ADD online_price NUMERIC(10, 2) DEFAULT NULL, ADD specialty VARCHAR(255) DEFAULT NULL, ADD experience LONGTEXT DEFAULT NULL, ADD title VARCHAR(50) DEFAULT NULL, ADD is_active TINYINT(1) DEFAULT 1 NOT NULL, ADD slug VARCHAR(255) NOT NULL, ADD photo_filename VARCHAR(255) DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(255) DEFAULT NULL, CHANGE telephone telephone VARCHAR(50) DEFAULT NULL, CHANGE address address VARCHAR(500) DEFAULT NULL');
        $this->addSql('ALTER TABLE psychologues ADD CONSTRAINT FK_68041280BF396750 FOREIGN KEY (id) REFERENCES professional (id) ON DELETE CASCADE');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_68041280989D9B62 ON psychologues (slug)');
        $this->addSql('ALTER TABLE reservation ADD country_code VARCHAR(10) NOT NULL, ADD selected_date DATE NOT NULL, ADD service_name VARCHAR(255) NOT NULL, CHANGE phone phone VARCHAR(20) NOT NULL, CHANGE cin cin VARCHAR(8) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE kine DROP FOREIGN KEY FK_4CC38C4FBF396750');
        $this->addSql('DROP INDEX UNIQ_4CC38C4F989D9B62 ON kine');
        $this->addSql('ALTER TABLE kine DROP address, DROP in_person_price, DROP online_price, DROP experience, DROP is_active, DROP slug, DROP photo_filename, DROP updated_at, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE email email VARCHAR(100) NOT NULL, CHANGE telephone telephone VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE baby_sitters DROP FOREIGN KEY FK_AB9FEA70BF396750');
        $this->addSql('DROP INDEX UNIQ_AB9FEA70989D9B62 ON baby_sitters');
        $this->addSql('ALTER TABLE baby_sitters DROP address, DROP in_person_price, DROP is_active, DROP slug, DROP photo_filename, DROP updated_at, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE email email VARCHAR(100) NOT NULL, CHANGE telephone telephone VARCHAR(20) NOT NULL, CHANGE formation_secourisme formation_secourisme TINYINT(1) NOT NULL');
        $this->addSql('DROP INDEX UNIQ_B3B573AA989D9B62 ON professional');
        $this->addSql('ALTER TABLE professional DROP slug, DROP is_active, DROP updated_at, CHANGE address address VARCHAR(255) NOT NULL, CHANGE in_person_price in_person_price VARCHAR(50) NOT NULL, CHANGE online_price online_price VARCHAR(50) DEFAULT NULL, CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE reservation DROP country_code, DROP selected_date, DROP service_name, CHANGE cin cin VARCHAR(255) NOT NULL, CHANGE phone phone VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE dames_accompagnement DROP FOREIGN KEY FK_9D4DDF4CBF396750');
        $this->addSql('DROP INDEX UNIQ_9D4DDF4C989D9B62 ON dames_accompagnement');
        $this->addSql('ALTER TABLE dames_accompagnement DROP address, DROP in_person_price, DROP is_active, DROP slug, DROP photo_filename, DROP updated_at, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE email email VARCHAR(100) NOT NULL, CHANGE telephone telephone VARCHAR(20) NOT NULL, CHANGE aide_mobilite aide_mobilite TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE infirmier DROP FOREIGN KEY FK_BFEC55B9BF396750');
        $this->addSql('DROP INDEX UNIQ_BFEC55B9989D9B62 ON infirmier');
        $this->addSql('ALTER TABLE infirmier DROP address, DROP in_person_price, DROP online_price, DROP is_active, DROP slug, DROP photo_filename, DROP updated_at, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE email email VARCHAR(100) NOT NULL, CHANGE telephone telephone VARCHAR(20) NOT NULL, CHANGE experience experience INT NOT NULL');
        $this->addSql('ALTER TABLE psychologues DROP FOREIGN KEY FK_68041280BF396750');
        $this->addSql('DROP INDEX UNIQ_68041280989D9B62 ON psychologues');
        $this->addSql('ALTER TABLE psychologues DROP in_person_price, DROP online_price, DROP specialty, DROP experience, DROP title, DROP is_active, DROP slug, DROP photo_filename, DROP updated_at, CHANGE nom nom VARCHAR(100) NOT NULL, CHANGE email email VARCHAR(100) NOT NULL, CHANGE telephone telephone VARCHAR(20) NOT NULL, CHANGE address address VARCHAR(100) NOT NULL');
    }
}
