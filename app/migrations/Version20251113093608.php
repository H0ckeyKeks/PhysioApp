<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251113093608 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE appointment (id INT AUTO_INCREMENT NOT NULL, therapist_id INT NOT NULL, patient_id INT NOT NULL, room_id INT NOT NULL, treatment_id INT NOT NULL, title VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, start DATETIME NOT NULL, end DATETIME NOT NULL, status VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_by VARCHAR(255) NOT NULL, INDEX IDX_FE38F84443E8B094 (therapist_id), INDEX IDX_FE38F8446B899279 (patient_id), INDEX IDX_FE38F84454177093 (room_id), INDEX IDX_FE38F844471C0366 (treatment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE health_insurance (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, street VARCHAR(255) NOT NULL, street_number VARCHAR(10) NOT NULL, zipcode VARCHAR(10) NOT NULL, city VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE note (id INT AUTO_INCREMENT NOT NULL, treatment_id INT NOT NULL, text LONGTEXT DEFAULT NULL, created_at DATE DEFAULT NULL COMMENT \'(DC2Type:date_immutable)\', created_by VARCHAR(255) DEFAULT NULL, INDEX IDX_CFBDFA14471C0366 (treatment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE patient (id INT AUTO_INCREMENT NOT NULL, health_insurance_id INT NOT NULL, surname VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, date_of_birth DATE NOT NULL COMMENT \'(DC2Type:date_immutable)\', street VARCHAR(255) NOT NULL, street_number VARCHAR(10) NOT NULL, zipcode VARCHAR(10) NOT NULL, city VARCHAR(255) NOT NULL, telephone VARCHAR(20) NOT NULL, email VARCHAR(255) NOT NULL, insurance_number VARCHAR(255) NOT NULL, INDEX IDX_1ADAD7EB66591349 (health_insurance_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE patient_therapist (patient_id INT NOT NULL, therapist_id INT NOT NULL, INDEX IDX_AAB6B1106B899279 (patient_id), INDEX IDX_AAB6B11043E8B094 (therapist_id), PRIMARY KEY(patient_id, therapist_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE practice (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, street VARCHAR(255) NOT NULL, street_number VARCHAR(10) NOT NULL, zipcode VARCHAR(10) NOT NULL, city VARCHAR(255) NOT NULL, telephone VARCHAR(20) NOT NULL, email VARCHAR(255) NOT NULL, tax_number VARCHAR(50) NOT NULL, bank_account VARCHAR(50) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE prescription (id INT AUTO_INCREMENT NOT NULL, patient_id INT NOT NULL, type VARCHAR(255) NOT NULL, diagnosis VARCHAR(255) NOT NULL, prescribing_physician VARCHAR(255) NOT NULL, date DATE NOT NULL COMMENT \'(DC2Type:date_immutable)\', number_of_treatments INT NOT NULL, prescription_cost DOUBLE PRECISION NOT NULL, status VARCHAR(255) NOT NULL, INDEX IDX_1FBFB8D96B899279 (patient_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE role (id INT AUTO_INCREMENT NOT NULL, rolename VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE room (id INT AUTO_INCREMENT NOT NULL, practice_id INT NOT NULL, label VARCHAR(255) NOT NULL, equipment VARCHAR(255) NOT NULL, capacity INT NOT NULL, availability TINYINT(1) NOT NULL, INDEX IDX_729F519BED33821 (practice_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE signature (id INT AUTO_INCREMENT NOT NULL, treatment_id INT NOT NULL, type VARCHAR(255) NOT NULL, signature LONGTEXT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_AE880141471C0366 (treatment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE therapist (id INT AUTO_INCREMENT NOT NULL, practice_id INT NOT NULL, subject VARCHAR(255) NOT NULL, qualifications VARCHAR(255) NOT NULL, INDEX IDX_C3D632FED33821 (practice_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE therapy_report (id INT AUTO_INCREMENT NOT NULL, treatment_id INT NOT NULL, text LONGTEXT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_by VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_BDDED5D9471C0366 (treatment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE treatment (id INT AUTO_INCREMENT NOT NULL, room_id INT NOT NULL, patient_id INT NOT NULL, prescription_id INT NOT NULL, date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', time TIME DEFAULT NULL COMMENT \'(DC2Type:time_immutable)\', duration INT DEFAULT NULL, place VARCHAR(50) NOT NULL, INDEX IDX_98013C3154177093 (room_id), INDEX IDX_98013C316B899279 (patient_id), INDEX IDX_98013C3193DB413D (prescription_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, role_id INT NOT NULL, practice_id INT NOT NULL, name VARCHAR(255) NOT NULL, password_hash VARCHAR(255) NOT NULL, password_code VARCHAR(255) DEFAULT NULL, password_code_time DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_8D93D649D60322AC (role_id), INDEX IDX_8D93D649ED33821 (practice_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F84443E8B094 FOREIGN KEY (therapist_id) REFERENCES therapist (id)');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F8446B899279 FOREIGN KEY (patient_id) REFERENCES patient (id)');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F84454177093 FOREIGN KEY (room_id) REFERENCES room (id)');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F844471C0366 FOREIGN KEY (treatment_id) REFERENCES treatment (id)');
        $this->addSql('ALTER TABLE note ADD CONSTRAINT FK_CFBDFA14471C0366 FOREIGN KEY (treatment_id) REFERENCES treatment (id)');
        $this->addSql('ALTER TABLE patient ADD CONSTRAINT FK_1ADAD7EB66591349 FOREIGN KEY (health_insurance_id) REFERENCES health_insurance (id)');
        $this->addSql('ALTER TABLE patient_therapist ADD CONSTRAINT FK_AAB6B1106B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE patient_therapist ADD CONSTRAINT FK_AAB6B11043E8B094 FOREIGN KEY (therapist_id) REFERENCES therapist (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE prescription ADD CONSTRAINT FK_1FBFB8D96B899279 FOREIGN KEY (patient_id) REFERENCES patient (id)');
        $this->addSql('ALTER TABLE room ADD CONSTRAINT FK_729F519BED33821 FOREIGN KEY (practice_id) REFERENCES practice (id)');
        $this->addSql('ALTER TABLE signature ADD CONSTRAINT FK_AE880141471C0366 FOREIGN KEY (treatment_id) REFERENCES treatment (id)');
        $this->addSql('ALTER TABLE therapist ADD CONSTRAINT FK_C3D632FED33821 FOREIGN KEY (practice_id) REFERENCES practice (id)');
        $this->addSql('ALTER TABLE therapy_report ADD CONSTRAINT FK_BDDED5D9471C0366 FOREIGN KEY (treatment_id) REFERENCES treatment (id)');
        $this->addSql('ALTER TABLE treatment ADD CONSTRAINT FK_98013C3154177093 FOREIGN KEY (room_id) REFERENCES room (id)');
        $this->addSql('ALTER TABLE treatment ADD CONSTRAINT FK_98013C316B899279 FOREIGN KEY (patient_id) REFERENCES patient (id)');
        $this->addSql('ALTER TABLE treatment ADD CONSTRAINT FK_98013C3193DB413D FOREIGN KEY (prescription_id) REFERENCES prescription (id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D649D60322AC FOREIGN KEY (role_id) REFERENCES role (id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D649ED33821 FOREIGN KEY (practice_id) REFERENCES practice (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F84443E8B094');
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F8446B899279');
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F84454177093');
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F844471C0366');
        $this->addSql('ALTER TABLE note DROP FOREIGN KEY FK_CFBDFA14471C0366');
        $this->addSql('ALTER TABLE patient DROP FOREIGN KEY FK_1ADAD7EB66591349');
        $this->addSql('ALTER TABLE patient_therapist DROP FOREIGN KEY FK_AAB6B1106B899279');
        $this->addSql('ALTER TABLE patient_therapist DROP FOREIGN KEY FK_AAB6B11043E8B094');
        $this->addSql('ALTER TABLE prescription DROP FOREIGN KEY FK_1FBFB8D96B899279');
        $this->addSql('ALTER TABLE room DROP FOREIGN KEY FK_729F519BED33821');
        $this->addSql('ALTER TABLE signature DROP FOREIGN KEY FK_AE880141471C0366');
        $this->addSql('ALTER TABLE therapist DROP FOREIGN KEY FK_C3D632FED33821');
        $this->addSql('ALTER TABLE therapy_report DROP FOREIGN KEY FK_BDDED5D9471C0366');
        $this->addSql('ALTER TABLE treatment DROP FOREIGN KEY FK_98013C3154177093');
        $this->addSql('ALTER TABLE treatment DROP FOREIGN KEY FK_98013C316B899279');
        $this->addSql('ALTER TABLE treatment DROP FOREIGN KEY FK_98013C3193DB413D');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D649D60322AC');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D649ED33821');
        $this->addSql('DROP TABLE appointment');
        $this->addSql('DROP TABLE health_insurance');
        $this->addSql('DROP TABLE note');
        $this->addSql('DROP TABLE patient');
        $this->addSql('DROP TABLE patient_therapist');
        $this->addSql('DROP TABLE practice');
        $this->addSql('DROP TABLE prescription');
        $this->addSql('DROP TABLE role');
        $this->addSql('DROP TABLE room');
        $this->addSql('DROP TABLE signature');
        $this->addSql('DROP TABLE therapist');
        $this->addSql('DROP TABLE therapy_report');
        $this->addSql('DROP TABLE treatment');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
