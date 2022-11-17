<?php

namespace Modules\Estate\DataTransferObject;

class EstateDetailsDto
{
    private array $estateAttributes = [];
    private array $attributeIDs = [];
    private array $retrievedAttributes = [];
    public function __construct(array $estateData)
    {
        foreach ($estateData as $estateAttribute) {
            $estateAttributeID = $estateAttribute['attribute'];
            $this->estateAttributes[$estateAttributeID] =
                new EstateAttributeDto(
                    $estateAttributeID,
                    $estateAttribute['value']
                );
            $this->attributeIDs[] = $estateAttributeID;
        }
    }
    public function getIDs(): array
    {
        return $this->attributeIDs;
    }
    public function getValue(int $attributeID): string|int
    {
        return $this->estateAttributes[$attributeID]->value;
    }
    public function setRetrievedAttributes(array $retrievedAttributes)
    {
        $this->retrievedAttributes = $retrievedAttributes;
        return $this;
    }
    public function format(int $estateID)
    {
        $formattedDetails = [];
        foreach ($this->estateAttributes as $estateAttribute) {
            $type = $this->retrievedAttributes[$estateAttribute->attribute]->type;
            $isUserDefinedAttribute = $type == 'number' || $type == 'string';
            $attributeValue = $isUserDefinedAttribute ? [
                'value' => $estateAttribute->value,
                'type' => $type,
            ] : [];
            $formattedDetails[] = [
                'estate_id' => $estateID,
                'estate_attribute_id' => $estateAttribute->attribute,
                'type' => !$isUserDefinedAttribute ? "select" : "user_value",
                'estate_attribute_value_id' => $isUserDefinedAttribute ? null : $estateAttribute->value,
                'value' => \json_encode($attributeValue),
            ];
        }
        return $formattedDetails;
    }
}