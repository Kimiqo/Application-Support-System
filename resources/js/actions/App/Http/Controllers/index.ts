import DashboardController from './DashboardController'
import ActivityController from './ActivityController'
import ActivityUpdateController from './ActivityUpdateController'
import HandoverController from './HandoverController'
import ReportsController from './ReportsController'
import TeamController from './TeamController'
import Settings from './Settings'

const Controllers = {
    DashboardController: Object.assign(DashboardController, DashboardController),
    ActivityController: Object.assign(ActivityController, ActivityController),
    ActivityUpdateController: Object.assign(ActivityUpdateController, ActivityUpdateController),
    HandoverController: Object.assign(HandoverController, HandoverController),
    ReportsController: Object.assign(ReportsController, ReportsController),
    TeamController: Object.assign(TeamController, TeamController),
    Settings: Object.assign(Settings, Settings),
}

export default Controllers