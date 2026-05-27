<?php

namespace App\Services;

use Opis\JsonSchema\Validator;
use Opis\JsonSchema\Errors\ErrorFormatter;
use Opis\JsonSchema\ValidationResult;

class OvaSchemaValidator
{
    private ?Validator $validator = null;
    private ?object $schema = null;

    public function __construct()
    {
        $this->validator = new Validator();
        $schemaPath = resource_path('schemas/ova-export.schema.json');

        if (! file_exists($schemaPath)) {
            throw new \RuntimeException("Schema file not found: {$schemaPath}");
        }

        $schemaContent = file_get_contents($schemaPath);
        $this->schema = json_decode($schemaContent);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Invalid JSON schema: '.json_last_error_msg());
        }
    }

    public function validate(array $data): ValidationResult
    {
        $dataJson = json_encode($data);

        return $this->validator->validate(
            json_decode($dataJson),
            $this->schema
        );
    }

    public function validateOrFail(array $data): void
    {
        $result = $this->validate($data);

        if (! $result->isValid()) {
            $formatter = new ErrorFormatter();
            $errors = $formatter->format($result->error());

            $messages = [];
            foreach ($errors as $pointer => $errorList) {
                foreach ($errorList as $error) {
                    $messages[] = "{$pointer}: {$error}";
                }
            }

            throw new \InvalidArgumentException(
                "JSON structure validation failed:\n".implode("\n", $messages)
            );
        }
    }
}
