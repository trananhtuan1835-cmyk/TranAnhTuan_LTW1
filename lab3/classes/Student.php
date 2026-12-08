<?php
class Student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;
    public string $className;

    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp,
        string $className = ""
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
        $this->className = $className;
    }

    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    public function getAge(): int
    {
        return (int) date("Y") - $this->birthYear;
    }

    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    public function getRank(): string
    {
        $average = $this->getAverage();
        if ($average >= 9) {
            return "Xuất sắc";
        }
        if ($average >= 8) {
            return "Giỏi";
        }
        if ($average >= 6.5) {
            return "Khá";
        }
        if ($average >= 5) {
            return "Trung bình";
        }
        return "Yếu";
    }

    public function getScholarship(): bool
    {
        return $this->getAverage() >= 8 && min($this->scoreHtml, $this->scoreCss, $this->scorePhp) >= 7;
    }

    public function showInfo(): void
    {
        $scholarship = $this->getScholarship() ? "Đạt" : "Không";
        echo "
        <tr>
            <td>{$this->studentId}</td>
            <td>{$this->fullName}</td>
            <td>{$this->gender}</td>
            <td>{$this->birthYear}</td>
            <td>{$this->getAge()}</td>
            <td>{$this->className}</td>
            <td>{$this->scoreHtml}</td>
            <td>{$this->scoreCss}</td>
            <td>{$this->scorePhp}</td>
            <td>{$this->getTotalScore()}</td>
            <td>{$this->getAverage()}</td>
            <td>{$this->getRank()}</td>
            <td>{$scholarship}</td>
        </tr>";
    }
}
