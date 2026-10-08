<?php
define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/NerisSchemaCheck.php';
use App\Core\NerisSchemaCheck;
function expect(bool $ok,string $name):void{if(!$ok)throw new Exception($name);}
expect(count(NerisSchemaCheck::report([]))>0,'Required incident sections');
expect(NerisSchemaCheck::check(['type'=>'boolean'],false)===[],'False');
expect(NerisSchemaCheck::check(['type'=>'integer','minimum'=>0],0)===[],'Zero');
expect(NerisSchemaCheck::check(['type'=>'integer'],false)!==[],'Boolean not number');
expect(NerisSchemaCheck::check(['type'=>'object','required'=>['x'],'properties'=>['x'=>['type'=>'string']],'additionalProperties'=>false],(object)['x'=>'ok','extra'=>1])!==[],'Unexpected key');
expect(NerisSchemaCheck::check(['anyOf'=>[['type'=>'null'],['type'=>'integer']]],null)===[],'Nullable');
expect(NerisSchemaCheck::check(['type'=>'array','minItems'=>1],[])!==[],'Minimum entries');
expect(NerisSchemaCheck::check(['type'=>'array','uniqueItems'=>true],[1,1])!==[],'Unique entries');
expect(NerisSchemaCheck::check(['type'=>'number','exclusiveMinimum'=>0],0)!==[],'Numeric bounds');
expect(NerisSchemaCheck::check(['type'=>'string','pattern'=>'^FD\\d{8}$'],'BAD')!==[],'Identity pattern');
expect(NerisSchemaCheck::check(['type'=>'string','format'=>'date-time'],'2026-02-30T12:00:00Z')!==[],'Invalid calendar');
expect(NerisSchemaCheck::check(['type'=>'string','format'=>'date-time'],'2026-10-08T12:00:00-04:00')===[],'Valid offset');
expect(NerisSchemaCheck::check(['type'=>'string','format'=>'date-time'],'2026-10-08T12:00:00')!==[],'Missing offset');
expect(NerisSchemaCheck::check(['$ref'=>'#/components/schemas/ActionTacticPayload'],(object)['action_noaction'=>(object)['type'=>'NOACTION']])!==[],'Discriminated required field');
expect(NerisSchemaCheck::check(['$ref'=>'#/components/schemas/ActionTacticPayload'],(object)['action_noaction'=>(object)['type'=>'ACTION','actions'=>[]]])===[],'Action branch');
echo "NERIS structural validator: 15 checks passed.\n";
