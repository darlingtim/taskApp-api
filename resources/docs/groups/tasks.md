# Tasks


## List all tasks.




> Example request:

```bash
curl -X GET \
    -G "/api/v1/task" \
    -H "Content-Type: application/json" \
    -H "Accept: application/json"
```

```javascript
const url = new URL(
    "/api/v1/task"
);

let headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response => response.json());
```


> Example response (200):

```json
{
    "status": 200,
    "data": [
        {
            "id": 1,
            "title": "Draft project plan",
            "body": "Prepare the project timeline",
            "start_date": "2026-12-06",
            "end_date": "2026-12-10"
        }
    ]
}
```
<div id="execution-results-GETapi-v1-task" hidden>
    <blockquote>Received response<span id="execution-response-status-GETapi-v1-task"></span>:</blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-task"></code></pre>
</div>
<div id="execution-error-GETapi-v1-task" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-task"></code></pre>
</div>
<form id="form-GETapi-v1-task" data-method="GET" data-path="api/v1/task" data-authed="0" data-hasfiles="0" data-headers='{"Content-Type":"application\/json","Accept":"application\/json"}' onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-task', this);">
<h3>
    Request&nbsp;&nbsp;&nbsp;
        <button type="button" style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-tryout-GETapi-v1-task" onclick="tryItOut('GETapi-v1-task');">Try it out ⚡</button>
    <button type="button" style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-canceltryout-GETapi-v1-task" onclick="cancelTryOut('GETapi-v1-task');" hidden>Cancel</button>&nbsp;&nbsp;
    <button type="submit" style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-executetryout-GETapi-v1-task" hidden>Send Request 💥</button>
    </h3>
<p>
<small class="badge badge-green">GET</small>
 <b><code>api/v1/task</code></b>
</p>
</form>


## Create a task.




> Example request:

```bash
curl -X POST \
    "/api/v1/task" \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
    -d '{"title":"Draft project plan","body":"Prepare the project timeline","start_date":"2026-12-06","end_date":"2026-12-10"}'

```

```javascript
const url = new URL(
    "/api/v1/task"
);

let headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "Draft project plan",
    "body": "Prepare the project timeline",
    "start_date": "2026-12-06",
    "end_date": "2026-12-10"
}

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response => response.json());
```


> Example response (200):

```json
{
    "status": 200,
    "message": "Your task 'Draft project plan' was successfully created!"
}
```
<div id="execution-results-POSTapi-v1-task" hidden>
    <blockquote>Received response<span id="execution-response-status-POSTapi-v1-task"></span>:</blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-task"></code></pre>
</div>
<div id="execution-error-POSTapi-v1-task" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-task"></code></pre>
</div>
<form id="form-POSTapi-v1-task" data-method="POST" data-path="api/v1/task" data-authed="0" data-hasfiles="0" data-headers='{"Content-Type":"application\/json","Accept":"application\/json"}' onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-task', this);">
<h3>
    Request&nbsp;&nbsp;&nbsp;
        <button type="button" style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-tryout-POSTapi-v1-task" onclick="tryItOut('POSTapi-v1-task');">Try it out ⚡</button>
    <button type="button" style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-canceltryout-POSTapi-v1-task" onclick="cancelTryOut('POSTapi-v1-task');" hidden>Cancel</button>&nbsp;&nbsp;
    <button type="submit" style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-executetryout-POSTapi-v1-task" hidden>Send Request 💥</button>
    </h3>
<p>
<small class="badge badge-black">POST</small>
 <b><code>api/v1/task</code></b>
</p>
<h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
<p>
<b><code>title</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
<input type="text" name="title" data-endpoint="POSTapi-v1-task" data-component="body" required  hidden>
<br>
Task title.
</p>
<p>
<b><code>body</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
<input type="text" name="body" data-endpoint="POSTapi-v1-task" data-component="body" required  hidden>
<br>
Task details.
</p>
<p>
<b><code>start_date</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
<input type="text" name="start_date" data-endpoint="POSTapi-v1-task" data-component="body" required  hidden>
<br>
Start date in YYYY-MM-DD format, today or later.
</p>
<p>
<b><code>end_date</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
<input type="text" name="end_date" data-endpoint="POSTapi-v1-task" data-component="body" required  hidden>
<br>
End date in YYYY-MM-DD format, on or after the start date.
</p>

</form>


## Update a task.




> Example request:

```bash
curl -X POST \
    "/api/v1/task/1" \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
    -d '{"title":"Draft project plan","body":"Prepare the project timeline","start_date":"2026-12-06","end_date":"2026-12-10"}'

```

```javascript
const url = new URL(
    "/api/v1/task/1"
);

let headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "Draft project plan",
    "body": "Prepare the project timeline",
    "start_date": "2026-12-06",
    "end_date": "2026-12-10"
}

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response => response.json());
```


> Example response (200):

```json
{
    "status": 200,
    "message": "Your Task was successfully updated!"
}
```
<div id="execution-results-POSTapi-v1-task--id-" hidden>
    <blockquote>Received response<span id="execution-response-status-POSTapi-v1-task--id-"></span>:</blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-task--id-"></code></pre>
</div>
<div id="execution-error-POSTapi-v1-task--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-task--id-"></code></pre>
</div>
<form id="form-POSTapi-v1-task--id-" data-method="POST" data-path="api/v1/task/{id}" data-authed="0" data-hasfiles="0" data-headers='{"Content-Type":"application\/json","Accept":"application\/json"}' onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-task--id-', this);">
<h3>
    Request&nbsp;&nbsp;&nbsp;
        <button type="button" style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-tryout-POSTapi-v1-task--id-" onclick="tryItOut('POSTapi-v1-task--id-');">Try it out ⚡</button>
    <button type="button" style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-canceltryout-POSTapi-v1-task--id-" onclick="cancelTryOut('POSTapi-v1-task--id-');" hidden>Cancel</button>&nbsp;&nbsp;
    <button type="submit" style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-executetryout-POSTapi-v1-task--id-" hidden>Send Request 💥</button>
    </h3>
<p>
<small class="badge badge-black">POST</small>
 <b><code>api/v1/task/{id}</code></b>
</p>
<h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
<p>
<b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
<input type="number" name="id" data-endpoint="POSTapi-v1-task--id-" data-component="url" required  hidden>
<br>
Task ID.
</p>
<h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
<p>
<b><code>title</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
<input type="text" name="title" data-endpoint="POSTapi-v1-task--id-" data-component="body" required  hidden>
<br>
Task title.
</p>
<p>
<b><code>body</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
<input type="text" name="body" data-endpoint="POSTapi-v1-task--id-" data-component="body" required  hidden>
<br>
Task details.
</p>
<p>
<b><code>start_date</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
<input type="text" name="start_date" data-endpoint="POSTapi-v1-task--id-" data-component="body" required  hidden>
<br>
Start date in YYYY-MM-DD format, today or later.
</p>
<p>
<b><code>end_date</code></b>&nbsp;&nbsp;<small>string</small>  &nbsp;
<input type="text" name="end_date" data-endpoint="POSTapi-v1-task--id-" data-component="body" required  hidden>
<br>
End date in YYYY-MM-DD format, on or after the start date.
</p>

</form>


## Delete a task.




> Example request:

```bash
curl -X DELETE \
    "/api/v1/task/1" \
    -H "Content-Type: application/json" \
    -H "Accept: application/json"
```

```javascript
const url = new URL(
    "/api/v1/task/1"
);

let headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response => response.json());
```


<div id="execution-results-DELETEapi-v1-task--id-" hidden>
    <blockquote>Received response<span id="execution-response-status-DELETEapi-v1-task--id-"></span>:</blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-task--id-"></code></pre>
</div>
<div id="execution-error-DELETEapi-v1-task--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-task--id-"></code></pre>
</div>
<form id="form-DELETEapi-v1-task--id-" data-method="DELETE" data-path="api/v1/task/{id}" data-authed="0" data-hasfiles="0" data-headers='{"Content-Type":"application\/json","Accept":"application\/json"}' onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-task--id-', this);">
<h3>
    Request&nbsp;&nbsp;&nbsp;
        <button type="button" style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-tryout-DELETEapi-v1-task--id-" onclick="tryItOut('DELETEapi-v1-task--id-');">Try it out ⚡</button>
    <button type="button" style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-canceltryout-DELETEapi-v1-task--id-" onclick="cancelTryOut('DELETEapi-v1-task--id-');" hidden>Cancel</button>&nbsp;&nbsp;
    <button type="submit" style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;" id="btn-executetryout-DELETEapi-v1-task--id-" hidden>Send Request 💥</button>
    </h3>
<p>
<small class="badge badge-red">DELETE</small>
 <b><code>api/v1/task/{id}</code></b>
</p>
<h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
<p>
<b><code>id</code></b>&nbsp;&nbsp;<small>integer</small>  &nbsp;
<input type="number" name="id" data-endpoint="DELETEapi-v1-task--id-" data-component="url" required  hidden>
<br>
Task ID.
</p>
</form>



