Purpose:
Actions represent named write/application use cases.

Default placement:
- `app/Actions`
- Follow existing project structure if it is more specific.
- Keep Action folders type-pure. Do not place Data Objects, Result objects, Enums, Exceptions, Resources, or Value Objects under `app/Actions/**`.

Rules:
- Prefer `final class` unless framework requirements, justified inheritance or project testing conventions require otherwise.
- Before relaxing `final` for testing, consider the real object, framework fakes, container substitution or an existing interface. Do not introduce an interface solely to bypass `final` when an existing testing mechanism is sufficient.
- Do not add an `Action` suffix. The namespace already explains the role.
- Expose one public entry method: `handle(...)`.
- Use the constructor only for dependencies.
- Actions may use Eloquent directly.
- Do not create repositories only to hide Eloquent.
- Put transaction boundaries in the Action when the use case needs atomicity.
- Keep framework-specific request and response concerns outside the Action.
- Do not accept `Request`, `FormRequest`, `JsonResponse`, `Response`, `RedirectResponse`, or `StreamedResponse` in Actions.
- Controllers and other adapters must map HTTP input into Data Objects, Value Objects, or explicit typed arguments before calling Actions.
- Actions should return models, Data/Result objects, enums, scalars, or domain/application results. Controllers format HTTP responses.
- Action-to-Action calls are exceptional and should only represent explicit orchestration of multiple full use cases.
- If Ports And Adapters are enabled, Actions may depend on Ports for real provider, infrastructure, package, legacy, runtime, or testability boundaries. Do not create a Port for every Action.
- With Ports And Adapters enabled, Actions must not call concrete adapters, official SDKs, Saloon Connectors, or HTTP clients. The Adapter performs the provider call and maps provider data and errors; the Action orchestrates the business operation through a Port.
- Without Ports And Adapters, an Action or queued Job may call a Saloon integration directly and map its result and exception at the use-case boundary.
- Put supporting classes in their matching architecture folders, for example `app/Data`, `app/Enums`, `app/Exceptions`, or their domain-first equivalents.

Good names:
- `CreateInvoice`
- `ApproveContract`
- `SyncCustomerAddress`

Bad names:
- `CreateInvoiceAction`
- `InvoiceManager`
- `ContractProcessor`

Good example:

```php
final class CreateInvoice
{
    public function handle(CreateInvoiceData $data): Invoice
    {
        return DB::transaction(function () use ($data): Invoice {
            return Invoice::create([
                'customer_id' => $data->customerId,
                'amount' => $data->amount->toInteger(),
            ]);
        });
    }
}
```

Bad example:

```php
final class InvoiceService
{
    public function create(Request $request): JsonResponse
    {
        // HTTP parsing, validation, persistence, mail, and response in one method.
    }
}
```
