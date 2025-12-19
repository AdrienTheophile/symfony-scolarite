<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251216213342 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE etudiant_diplome (etudiant_id INT NOT NULL, diplome_id INT NOT NULL, INDEX IDX_3FE303CADDEAB1A3 (etudiant_id), INDEX IDX_3FE303CA26F859E2 (diplome_id), PRIMARY KEY (etudiant_id, diplome_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE etudiant_diplome ADD CONSTRAINT FK_3FE303CADDEAB1A3 FOREIGN KEY (etudiant_id) REFERENCES etudiant (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE etudiant_diplome ADD CONSTRAINT FK_3FE303CA26F859E2 FOREIGN KEY (diplome_id) REFERENCES diplome (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE etudiant ADD promotion_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE etudiant ADD CONSTRAINT FK_717E22E3139DF194 FOREIGN KEY (promotion_id) REFERENCES promotion (id)');
        $this->addSql('CREATE INDEX IDX_717E22E3139DF194 ON etudiant (promotion_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE etudiant_diplome DROP FOREIGN KEY FK_3FE303CADDEAB1A3');
        $this->addSql('ALTER TABLE etudiant_diplome DROP FOREIGN KEY FK_3FE303CA26F859E2');
        $this->addSql('DROP TABLE etudiant_diplome');
        $this->addSql('ALTER TABLE etudiant DROP FOREIGN KEY FK_717E22E3139DF194');
        $this->addSql('DROP INDEX IDX_717E22E3139DF194 ON etudiant');
        $this->addSql('ALTER TABLE etudiant DROP promotion_id');
    }
}
