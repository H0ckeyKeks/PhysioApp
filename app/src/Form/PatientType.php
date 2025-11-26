<?php

namespace App\Form;


use App\Entity\HealthInsurance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PatientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $patient = $options['patient'] ?? null;

        $builder
            ->add('surname', TextType::class, [
                'label' => 'Vorname',
                'required' => true,
                'data' => $patient ? $patient->getSurname() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('name', TextType::class, [
                'label' => 'Name',
                'required' => true,
                'data' => $patient ? $patient->getName() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('dateOfBirth', DateType::class, [
                'label' => 'Geburtsdatum',
                'required' => true,
                'widget' => 'single_text',
                'data' => $patient && $patient->getDateOfBirth()
                    ? new \DateTimeImmutable($patient->getDateOfBirth())
                    : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('street', TextType::class, [
                'label' => 'Straße',
                'required' => true,
                'data' => $patient ? $patient->getStreet() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('streetNumber', TextType::class, [
                'label' => 'Hausnummer',
                'required' => true,
                'data' => $patient ? $patient->getStreetNumber() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('zipcode', TextType::class, [
                'label' => 'Postleitzahl',
                'required' => true,
                'data' => $patient ? $patient->getZipcode() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('city', TextType::class, [
                'label' => 'Ort',
                'required' => true,
                'data' => $patient ? $patient->getCity() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('telephone', TextType::class, [
                'label' => 'Telefon',
                'required' => true,
                'data' => $patient ? $patient->getTelephone() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'required' => true,
                'data' => $patient ? $patient->getEmail() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('insuranceNumber', TextType::class, [
                'label' => 'Versicherungsnummer',
                'required' => true,
                'data' => $patient ? $patient->getInsuranceNumber() : null,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('healthInsurance', EntityType::class, [
                'class' => HealthInsurance::class,
                'choice_label' => 'name',
                'label' => 'Krankenversicherung',
                'required' => true,
                'placeholder' => 'Bitte wählen Sie eine Krankenkasse aus...',
                'data' => $patient ? $patient->getHealthInsurance() : null,
                'attr' => ['class' => 'form-control'],
            ])
        ;
    }

    // Connect entity class
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'patient' => null,
        ]);
    }
}
