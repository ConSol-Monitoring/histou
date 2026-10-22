<?php

namespace tests\grafana;

class GraphpanelVictoriametricsTest extends \MyPHPUnitFrameworkTestCase
{
    public function testTargetDatasourceIsReference()
    {
        $target = new \histou\grafana\graphpanel\GraphPanelVictoriametricsTarget(array(
            'measurement' => 'metrics',
            'legendFormat' => '{{performanceLabel}}',
            'select' => array(array('value', 'value')),
            'tags' => array('host' => array('value' => 'host')),
            'datasource' => 'victoriametrics',
        ));
        $json = $target->jsonSerialize();
        // a plain datasource name is not resolved by grafana in scripted dashboards
        $this->assertSame(array('type' => 'prometheus', 'uid' => 'victoriametrics'), $json['datasource']);
    }
}
