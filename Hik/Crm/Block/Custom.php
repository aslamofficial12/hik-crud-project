<?php
namespace Hik\Crm\Block;

use Magento\Framework\View\Element\Template;

class Custom extends Template
{
    public function getCustomMessage()
    {
        return "Hello from Custom Block!";
    }
}
