<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230513111931 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE coeficient (id INT NOT NULL, user_id1_id INT NOT NULL, user_id2_id INT NOT NULL, coeficient_spearman DOUBLE PRECISION DEFAULT NULL, coeficient_cosin DOUBLE PRECISION DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_7FA05F31464EB667 ON coeficient (user_id1_id)');
        $this->addSql('CREATE INDEX IDX_7FA05F3154FB1989 ON coeficient (user_id2_id)');
        $this->addSql('CREATE TABLE product (id INT NOT NULL, name VARCHAR(255) NOT NULL, description TEXT DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE relevance (id INT NOT NULL, product_id INT NOT NULL, relevant_user_id INT NOT NULL, extrapolated_rating_spearman DOUBLE PRECISION DEFAULT NULL, extrapolated_rating_cosin DOUBLE PRECISION DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_703127CA4584665A ON relevance (product_id)');
        $this->addSql('CREATE INDEX IDX_703127CAFE787779 ON relevance (relevant_user_id)');
        $this->addSql('CREATE TABLE settings (id INT NOT NULL, treshold_spearman DOUBLE PRECISION NOT NULL, treshold_cosin DOUBLE PRECISION NOT NULL, kappa DOUBLE PRECISION NOT NULL, common_products_amount INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE "user" (id INT NOT NULL, name VARCHAR(255) NOT NULL, average_vote DOUBLE PRECISION DEFAULT NULL, is_admin BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE vote (id INT NOT NULL, product_id INT NOT NULL, voting_user_id INT NOT NULL, num_of_stars DOUBLE PRECISION NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_5A1085644584665A ON vote (product_id)');
        $this->addSql('CREATE INDEX IDX_5A108564A768A946 ON vote (voting_user_id)');
        $this->addSql('CREATE TABLE messenger_messages (id BIGSERIAL NOT NULL, body TEXT NOT NULL, headers TEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, available_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, delivered_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
        $this->addSql('CREATE OR REPLACE FUNCTION notify_messenger_messages() RETURNS TRIGGER AS $$
            BEGIN
                PERFORM pg_notify(\'messenger_messages\', NEW.queue_name::text);
                RETURN NEW;
            END;
        $$ LANGUAGE plpgsql;');
        $this->addSql('DROP TRIGGER IF EXISTS notify_trigger ON messenger_messages;');
        $this->addSql('CREATE TRIGGER notify_trigger AFTER INSERT OR UPDATE ON messenger_messages FOR EACH ROW EXECUTE PROCEDURE notify_messenger_messages();');
        $this->addSql('ALTER TABLE coeficient ADD CONSTRAINT FK_7FA05F31464EB667 FOREIGN KEY (user_id1_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE coeficient ADD CONSTRAINT FK_7FA05F3154FB1989 FOREIGN KEY (user_id2_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE relevance ADD CONSTRAINT FK_703127CA4584665A FOREIGN KEY (product_id) REFERENCES product (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE relevance ADD CONSTRAINT FK_703127CAFE787779 FOREIGN KEY (relevant_user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE vote ADD CONSTRAINT FK_5A1085644584665A FOREIGN KEY (product_id) REFERENCES product (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE vote ADD CONSTRAINT FK_5A108564A768A946 FOREIGN KEY (voting_user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE coeficient DROP CONSTRAINT FK_7FA05F31464EB667');
        $this->addSql('ALTER TABLE coeficient DROP CONSTRAINT FK_7FA05F3154FB1989');
        $this->addSql('ALTER TABLE relevance DROP CONSTRAINT FK_703127CA4584665A');
        $this->addSql('ALTER TABLE relevance DROP CONSTRAINT FK_703127CAFE787779');
        $this->addSql('ALTER TABLE vote DROP CONSTRAINT FK_5A1085644584665A');
        $this->addSql('ALTER TABLE vote DROP CONSTRAINT FK_5A108564A768A946');
        $this->addSql('DROP TABLE coeficient');
        $this->addSql('DROP TABLE product');
        $this->addSql('DROP TABLE relevance');
        $this->addSql('DROP TABLE settings');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE vote');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
