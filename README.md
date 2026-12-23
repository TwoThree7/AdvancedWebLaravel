# CHT2520 Assignment U2357437 Michael Butters

The README file (1500 words)

The README file has the following requirements.
Content:

Briefly introduce and explain the scenario.

The scenerio focused on within this assignment is development of a darts focused web application. During my expereince as president of the univeristy of huddersfield darts society i have encournted many lackluster darts applications. This is an atttempt to remedy this. Faults in other darts applications incluiide the abscene of statiscitcs tracking in compartions to peers. This element has striking importance when it comes to a competately natured sport.

Breifly describe the functionality that has been implemented and the technologies used.

Functionality implemented

Register/login using auth
A key requirement for developing a darts application would be a user base to which statistics can be tied to each indvivdual user. Furethermore a model can then be built on the basis of the user population as a whole. Utilising Auth a user can register for an account or log into an exisiting account. Validation and security exists to compete with current standards such as password hashing as well as password requirements.

UI/UX desgin using tailwind
Experience within previous roles has highlighted the importnance of a strong UI/UX foundation as to which applications can be tailored towards. A key focus in the design of this application was aesthic as well as functionality, as an inspiration APPLE's design methodology was applied to the styling of this application. The liquid glass and simplified design allows for a streamlined user expereince whilst also allowing for enhanced detail where required. This was acheived utilising front-end frameworks such as tailwind as well as modern CSS methodologies. Responsive design is also a cruical componenet of modern web applications where an extended librabry of screen sizes require an effective solution. Similar to most modern card based systems i have opted to develop 'tiles' each tile host its own self contained environment from statistics to match fixtures. If the space requirements dictate these tiles will display adjacent to each other or if nessacary stack on each other.

Start a match
The most imporant feature of a darts applciation would focus arround the sport itself, a large inspiration and key competetior in mind for this was target dartcounter. A user will select an opponent from the input as well as a format (501/301) and finally the user selects the requirements for the match to conclude. Upon this a fixture is generated and displays in the adjacent tile highlighted. clikcing on this tile will open a dialog model which will display a librbary of current match statistics as well as an input for a user to enter visits. Each visit and leg is recored as stored as this will be utilised to build the staticics model. the results of visits are also shown to the users to track match progess. A player can also undo the most recent visit if a score was incorrectly inputted as well as there being input validation for scores above 180 as well as 'bogey' checkouts and scores impossible to reach with a 3 dart visit.

Stats tiles
Largley the most cruical componet of statistic tracking and user imporvment is the tiles within the profile section. Two seperte models are consturcted and govern the display of the profile section. initially a personal user profile is built as well as a model built upon the total averages existanting within the current user population. This allows a user to compare their current standard agaisnt the userbase as a whole. I have chosen a simplified yet comprehensive design for displaying this information to a user. Rings are built which have a highlighted percentage of their circumfrence which displays a user ability against the average model. Also bars are constructed which also increase in length in the manner. Finally a table shows the results of a given users most recent games.

References

Provide a critical analysis of the app focussing on elements of good practice. For example, this might be
an aspect of Laravel, the use of a front-end framework, or choices you have made in how you have
written your code and structured your app.
This discussion should be supported by suitable code samples, clearly referenced to files in your
submission.
There should be analysis. For example, a discussion of the problem being solved and potential
limitations of the approach you have taken.
