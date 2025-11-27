<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251127095253 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE invoice (id INT AUTO_INCREMENT NOT NULL, patient_id INT DEFAULT NULL, prescription_id INT DEFAULT NULL, invoice_number VARCHAR(50) NOT NULL, invoice_date DATE NOT NULL, items_json JSON DEFAULT NULL, total_amount NUMERIC(10, 2) NOT NULL, status VARCHAR(20) NOT NULL, notes LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_906517442DA68207 (invoice_number), INDEX IDX_906517446B899279 (patient_id), INDEX IDX_9065174493DB413D (prescription_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE invoice ADD CONSTRAINT FK_906517446B899279 FOREIGN KEY (patient_id) REFERENCES patient (id)');
        $this->addSql('ALTER TABLE invoice ADD CONSTRAINT FK_9065174493DB413D FOREIGN KEY (prescription_id) REFERENCES prescription (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE invoice DROP FOREIGN KEY FK_906517446B899279');
        $this->addSql('ALTER TABLE invoice DROP FOREIGN KEY FK_9065174493DB413D');
        $this->addSql('DROP TABLE invoice');
    }
}
