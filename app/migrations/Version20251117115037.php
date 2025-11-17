<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251117115037 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE therapist ADD role_id INT NOT NULL, ADD user_id INT NOT NULL');
        $this->addSql('ALTER TABLE therapist ADD CONSTRAINT FK_C3D632FD60322AC FOREIGN KEY (role_id) REFERENCES role (id)');
        $this->addSql('ALTER TABLE therapist ADD CONSTRAINT FK_C3D632FA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_C3D632FD60322AC ON therapist (role_id)');
        $this->addSql('CREATE INDEX IDX_C3D632FA76ED395 ON therapist (user_id)');
        $this->addSql('ALTER TABLE treatment DROP place');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE therapist DROP FOREIGN KEY FK_C3D632FD60322AC');
        $this->addSql('ALTER TABLE therapist DROP FOREIGN KEY FK_C3D632FA76ED395');
        $this->addSql('DROP INDEX IDX_C3D632FD60322AC ON therapist');
        $this->addSql('DROP INDEX IDX_C3D632FA76ED395 ON therapist');
        $this->addSql('ALTER TABLE therapist DROP role_id, DROP user_id');
        $this->addSql('ALTER TABLE treatment ADD place VARCHAR(50) NOT NULL');
    }
}
