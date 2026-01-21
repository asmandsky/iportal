<?php

namespace iportal\api\controllers\DTO;

use JsonSerializable;

final class StandardResponseDTO implements JsonSerializable
{
    const SUCCESS = 'success';
    const ERROR = 'error';

    private string $status;
    private string $message = '';
    private array $comments = [];
    private array $data = [];

    /**
     * @param string $status
     * @param string $message
     * @param array $comments
     */
    public function __construct(string $status, string $message, array $comments = [])
    {
        $this->status = $status;
        $this->message = $message;
        $this->comments = $comments;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'message' => $this->message,
            'comments' => $this->comments,
            'data' => $this->data
        ];
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    /**
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return array
     */
    public function getComments(): array
    {
        return $this->comments;
    }

    /**
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @param array $data
     */
    public function setData(array $data): void
    {
        $this->data = $data;
    }

    /**
     * @return array
     */
    public function getData(): array
    {
        return $this->data;
    }
}