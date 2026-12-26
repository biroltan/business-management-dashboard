<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/Operations.php';
use Portfolio\Operations;
use function Portfolio\escape;
use function Portfolio\money;

function check(bool $condition, string $message = 'Assertion failed'): void {
    if (!$condition) { throw new RuntimeException($message); }
}
function rejects(callable $action): void {
    try { $action(); } catch (DomainException $error) { return; }
    throw new RuntimeException('Expected a validation failure');
}
function setup(): array {
    $app=Operations::memory(); $customer=$app->customer('Example Buyer','buyer@example.com');
    return [$app,$customer,$app->rfq($customer,'Synthetic product',24)];
}
$tests = [
    'synthetic end-to-end workflow'=>static function():void { $app=Portfolio\demo();check($app->summary()['rfqs']===3);check($app->summary()['approved']===1); },
    'integer-cent totals'=>static function():void { [$app,,$id]=setup();check((int)$app->quote($id,1850)['total_cents']===44400); },
    'duplicate quote is idempotent'=>static function():void { [$app,,$id]=setup();$first=$app->quote($id,1850);check($first===$app->quote($id,1850)); },
    'price mismatch rejected'=>static function():void { [$app,,$id]=setup();$app->quote($id,1850);rejects(static fn()=>$app->quote($id,1900)); },
    'new RFQ cannot be approved'=>static function():void { [$app,,$id]=setup();rejects(static fn()=>$app->approve($id)); },
    'quoted RFQ approval'=>static function():void { [$app,,$id]=setup();$app->quote($id,100);$app->approve($id);check($app->rows()[0]['state']==='approved'); },
    'repeat approval rejected'=>static function():void { [$app,,$id]=setup();$app->quote($id,100);$app->approve($id);rejects(static fn()=>$app->approve($id)); },
    'unknown RFQ rejected'=>static function():void { [$app]=setup();rejects(static fn()=>$app->quote(9999,100)); },
    'unknown approval rejected'=>static function():void { [$app]=setup();rejects(static fn()=>$app->approve(9999)); },
    'unknown customer rejected'=>static function():void { [$app]=setup();rejects(static fn()=>$app->rfq(9999,'Demo',1)); },
    'quantity limits'=>static function():void { [$app,$customer]=setup();foreach([0,-1,10001] as $quantity){rejects(static fn()=>$app->rfq($customer,'Demo',$quantity));} },
    'unit price limits'=>static function():void { [$app,,$id]=setup();foreach([0,-1,100000001] as $price){rejects(static fn()=>$app->quote($id,$price));} },
    'empty product rejected'=>static function():void { [$app,$customer]=setup();rejects(static fn()=>$app->rfq($customer,' ',1)); },
    'invalid email rejected'=>static function():void { $app=Operations::memory();rejects(static fn()=>$app->customer('Demo','invalid')); },
    'empty customer rejected'=>static function():void { $app=Operations::memory();rejects(static fn()=>$app->customer('','a@example.com')); },
    'long product rejected'=>static function():void { [$app,$customer]=setup();rejects(static fn()=>$app->rfq($customer,str_repeat('x',121),1)); },
    'transaction recovers after failure'=>static function():void { [$app,,$id]=setup();rejects(static fn()=>$app->quote(9999,100));check((int)$app->quote($id,100)['total_cents']===2400); },
    'SQL injection remains data'=>static function():void { $app=Operations::memory();$customer=$app->customer("'); DROP TABLE customers;--",'demo@example.com');$app->rfq($customer,'Demo',1);check($app->summary()['customers']===1); },
    'HTML output escaping'=>static function():void { check(escape('<script>"x"</script>')==='&lt;script&gt;&quot;x&quot;&lt;/script&gt;'); },
    'display money rounding'=>static function():void { check(money(1850)==='$18.50');check(money(1)==='$0.01'); },
    'maximum total uses integer arithmetic'=>static function():void { $app=Operations::memory();$c=$app->customer('Demo','demo@example.com');$id=$app->rfq($c,'Demo',10000);check((int)$app->quote($id,100000000)['total_cents']===1000000000000); },
    'no filesystem database required'=>static function():void { $app=Operations::memory();check($app->summary()['rfqs']===0); },
];
$failed=0;
foreach($tests as $name=>$test){try{$test();echo 'PASS ',$name,PHP_EOL;}catch(Throwable $error){$failed++;echo 'FAIL ',$name,': ',$error->getMessage(),PHP_EOL;}}
echo json_encode(['tests'=>count($tests),'passed'=>count($tests)-$failed,'failed'=>$failed],JSON_THROW_ON_ERROR),PHP_EOL;
exit($failed===0?0:1);
