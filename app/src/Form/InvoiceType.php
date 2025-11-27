<?php

namespace App\Form;


use App\Entity\Patient;
use App\Entity\Prescription;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InvoiceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'choice_label' => function(Patient $patient) {
                    return $patient->getName() . ', ' . $patient->getSurname();
                },
                'label' => 'Patient',
                'placeholder' => 'Bitte wählen Sie einen Patienten aus...',
                'attr'=>['class'=>'form-control'],
            ])

            ->add('prescription', EntityType::class, [
                'class' => Prescription::class,
                'choice_label' => function(Prescription $prescription) {
                    return $prescription->getType() . ' - ' . $prescription->getDate()->format('d.m.Y') . ' (' . $prescription->getNumberOfTreatments() . 'x)';
                },
                'required' => false,
                'placeholder' => 'Optional: Verordnung auswählen...',
                'attr'=>['class'=>'form-control'],
            ])

            ->add('invoiceDate', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Rechnungsdatum',
                'attr'=>['class'=>'form-control'],
            ])

            ->add('totalAmount', TextType::class, [
                'label' => 'Gesamtbetrag',
                'attr'=>['class'=>'form-control'],
            ])

            ->add('notes', TextareaType::class, [
                'required' => false,
                'label' => 'Notizen',
                'attr'=>['class'=>'form-control'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'invoice' => null,
        ]);
    }
}
