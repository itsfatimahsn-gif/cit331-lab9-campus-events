## Task 2: JSON storage

1. What does loadEvents() return if the JSON file is missing or damaged?

   It returns an empty array so the application does not crash.

2. Why is JSON_THROW_ON_ERROR useful?

   It allows JSON errors to be caught and handled using try and catch.

3. Why does saveEvents() use LOCK_EX?

   It prevents simultaneous writes from interfering with each other.

4. Why is the data folder protected with .htaccess?

   It prevents visitors from directly downloading the JSON data through the browser.

5. What happens if the JSON file is temporarily renamed?

   loadEvents() returns an empty array because the expected file cannot be found.