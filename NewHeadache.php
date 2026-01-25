<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    class Person
    {
        public string $name;        // accessible everywhere
        protected int $age;         // class + subclasses
        private string $ssn;        // class only

        public function __construct(string $name, int $age, string $ssn)
        {
            $this->name = $name;
            $this->age = $age;
            $this->ssn = $ssn;
        }

        public function getSSN(): string
        {
            return $this->ssn;      // controlled access to private
        }

        protected function birthday(): void
        {
            $this->age++;
        }

        private function logSSN(): void
        {
            echo $this->ssn;
        }
    }

    ?>

</body>

</html>