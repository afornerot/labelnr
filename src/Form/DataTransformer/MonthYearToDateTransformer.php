<?php

namespace App\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;

class MonthYearToDateTransformer implements DataTransformerInterface
{
    public function transform($value): ?string
    {
        if (null === $value) {
            return null;
        }

        return $value->format('m/Y');
    }

    public function reverseTransform($value): ?\DateTime
    {
        if (null === $value || '' === trim($value)) {
            return null;
        }

        $value = trim($value);

        if (!preg_match('/^(\d{1,2})\/(\d{4})$/', $value, $matches)) {
            throw new TransformationFailedException('Le format attendu est mm/aaaa.');
        }

        $month = (int) $matches[1];
        $year = (int) $matches[2];

        if ($month < 1 || $month > 12) {
            throw new TransformationFailedException('Le mois doit être compris entre 01 et 12.');
        }

        try {
            $date = new \DateTime(sprintf('%d-%02d-01 00:00:00', $year, $month));
        } catch (\Exception $e) {
            throw new TransformationFailedException('Date invalide.', 0, $e);
        }

        return $date;
    }
}
