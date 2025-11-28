<?php

namespace App\Form;

use App\Entity\Patient;
use App\Entity\Treatment;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $report = $options['report'];

        $builder
            ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'choice_label' => function (Patient $patient) {
                    return sprintf(
                        '%s %s (%s)',
                        $patient->getName(),
                        $patient->getSurname(),
                        $patient->getDateOfBirth()
                    );
                },
                'label' => 'Patient',
                'placeholder' => '-- Bitte Patient auswählen --',
                'attr' => [
                    'class' => 'form-select',
                    'id' => 'report_patient'
                ],
                'mapped' => false,
                'data' => $report ? $report->getPatient() : null,
                'required' => true,
            ]);
        if (!$report){
            $builder->add('treatment', EntityType::class, [
                'class' => Treatment::class,
                'choice_label' => function (Treatment $treatment) {
                    $label = 'Behandlung vom ' . $treatment->getDate()->format('d.m.Y');

                    if ($treatment->getType()) {
                        $label .= ' (' . $treatment->getType() . ')';
                    }

                    return $label;
                },
                'label' => 'Behandlung',
                'placeholder' => '-- Zunächst Patient auswählen --',
                'attr' => [
                    'class' => 'form-select',
                    'id' => 'report_treatment'
                ],
                // In edit mode: only current treatment as choice
                // in new mode: all treatments (filled via AJAX)
                'choices' => $report ? [$report->getTreatment()] : [],
                'data' => $report ? $report->getTreatment() : null,
                'required' => $report ? false : true // in edit: optional, in new: required
            ]);
        }

            $builder->add('text', TextareaType::class, [
                'label' => 'Berichtstext',
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 15,
                    'placeholder' => 'Schreiben Sie hier Ihren Therapiebericht...'
                ],
                'data' => $report ? $report->getText() : null,
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'report' => null,
        ]);
    }
}
