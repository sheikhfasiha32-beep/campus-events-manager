# API Testing Notes

## Project
Campus Events Manager – CIT331 Lab 9

## API Testing

The Live API page uses JavaScript Fetch API to retrieve data asynchronously from the PHP API endpoint.

### Testing Steps
1. Start Apache from XAMPP.
2. Open `live.html` in the browser through localhost.
3. Open browser Developer Tools using F12.
4. Select the Network tab.
5. Reload the page.
6. Select the API request.
7. Check the Response and Headers sections.

## API Testing Results

| Test | Expected Result | Actual Result |
|---|---|---|
| API request | Successful response | Pending testing |
| JSON response | Valid JSON data | Pending testing |
| Content-Type | application/json | Pending testing |
| Fetch API | Data displayed on page | Pending testing |

## Observations
The Fetch API allows the browser to request data from the PHP backend without reloading the complete page.

## Issues and Solutions
- If the API does not respond, check that Apache is running.
- If JSON is invalid, check the PHP API response.
- If the request fails, verify the API URL.

## Conclusion
This project demonstrates asynchronous JavaScript communication with a PHP backend using the Fetch API and JSON data.
