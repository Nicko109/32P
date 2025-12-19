<?php
//При создании обьекта, вся его конфигурация помещается в отдельный класс
class ControllerConfiguration
{
    private string $name;
    private string $action;

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getAction(): string
    {
        return $this->action;
    }

    /**
     * @param string $name
     * @param string $action
     */
    public function __construct(string $name, string $action)
    {
        $this->name = $name;
        $this->action = $action;
    }


}

class Controller
{
    private ControllerConfiguration $controllerConfiguration;

    /**
     * @param ControllerConfiguration $controllerConfiguration
     */
    public function __construct(ControllerConfiguration $controllerConfiguration)
    {
        $this->controllerConfiguration = $controllerConfiguration;
    }

    public function getConfiguration(): string
    {
        return $this->controllerConfiguration->getName() . '@' . $this->controllerConfiguration->getAction();
    }
}

$configuration = new ControllerConfiguration('PostControllerer', 'index');
$configuration2 = new ControllerConfiguration('PostControllerer', 'show');
$configuration3 = new ControllerConfiguration('PostControllerer', 'delete');
$controller = new Controller($configuration);
$controller2 = new Controller($configuration2);
$controller3 = new Controller($configuration3);
var_dump($controller->getConfiguration());
var_dump($controller2->getConfiguration());
var_dump($controller3->getConfiguration());