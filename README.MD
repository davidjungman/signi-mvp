## Notes
- Normally I'd put data/dump.sql into docker-compose.yml, but it refused it for its comment. To save time, I just manually imported it. 
- In need, we could in ContactProvider firstly fetch all, group them by contact and then pass only the relevant. Its less clean and readable but will help with performance issues if we have dozens of results per request.
- Current solutions makes 2 selects, it could be reduced to 1 with ease.
- I worked with database as read-only ( I cant modify it or change structure ) as I do not know the contexts of the idea it was created under.
- I kept entities very simple as this is just coding interview but on first glance I could see some scenarios for embedded entities or other modifications.
- I passed on comments about missing foreign keys as I expect it was used just as symbolic that the database is bigger and for this MVP this was enough.

## Improvement propositions

### Workspace
Workspace keyword is often reserved in application designs for multi-tenant database, which was my original understanding.
If such statement is true, there is too many data, limiting us from having doctrine resolver which would "stick" these filter for us on every filter - we could move such filter to header and not putting this need on developer to "remember" filter every entity by it.

### Usage of incremental ids
incremental ids ( integers ) are outdated. They are not safe and hard to work with. Id recommend switching to Uuids - Doctrine & Symfony already support it.

### JSON in MariaDB
Maria is terrible database choice in need of JSONs in database. I'd recommend switching to PSQL as it offers JSONBs, for great performance in searches and ORM offers automatic transformation to DTOs, effectively using JSONs as fake-relation - great performance for searching in them.

If JSONs are something we know we will be working on a lot, I'd consider ODM and MongoDB, but it has its own issues with Symfony ( not idea for this tech-stack, Node.js is much better choice here )

The whole design of workspace_custom_input + workspace_custom_input_value is terrible as everything is stored as longtext - and there is no validation on database level even possible + we cant even attempt to index it properly.
It also requires a large amount of rows just to store it. This would be great use-case for JSON-Bs. 

### Indexes
The database is missing indexes for example on contact's email - just as composite key.

### Flags
Feature flag design is not easy understandable just from glance to database. They are stored as integers, telling developer or BI nothing. I transformed them into Enum in the application but just by guessing what they should represent from the example response. I'd either recommend using them as jsons ( in need of array ) or as string ( if there is only 1).
    Same goes for feature_flags_delete on workspace, there is several occurrences

### Inconsistencies in API Response
There is a mix of cases - snake_case and camelCase. I had to use serializer names to fix it only on API layer to not make messy code. However, even to receiver ( frontend ) this is chaotic and not ideal.

### Database-First vs API-First
I believe this design chose Database-First access in design, however in my experience, unless we are dealing in millions of records, API-First is always better in terms of delivery, bugs in code and ease of cooperation between Backend and Frontend.
I was forced to use transformers unless I wanted to make query, fetch it unhydrated and pass it to frontend. Yes, I could do that, but it reduces code readability and maintainability by a lot. If we had API-first access, the database would be structured by the needs of frontend and in ideal scenario, there would be no need for transformers, worst-case scenario, we would have to use one normalizer to pass special data to the response.

## How to start  & test ?
### Setup
1. `docker-compose up -d`
2. Run `composer install` <- this step could be easily added to Dockerfile if needed
3. go to localhost/adminer.php, login with:
   - db: "db"
   - username: "root"
   - password: "password"
4. click upload and put there the data/dump.sql
5. Done

### Test
- Call this API endpoint through postman or browser
> GET localhost/api/v1/workspace/:id/contact?firstname=Test&lastname=Tester55
- `firstname`, `lastname`, `email` filters are query parameters, all optional
- `:id` is workspace id ( integer )

### Api Doc
- Go to `localhost/api/doc` for swagger preview of the API endpoint structure and documentation.
- In need to download the swagger, go to `localhost/api/doc.json`