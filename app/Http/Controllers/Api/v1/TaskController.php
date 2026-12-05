<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\task;
use Illuminate\Support\Facades\Validator;
use Exception;

class TaskController extends Controller
{
    //
    /**
     * List all tasks.
     *
     * @group Tasks
     * @response 200 {"status":200,"data":[{"id":1,"title":"Draft project plan","body":"Prepare the project timeline","start_date":"2026-12-06","end_date":"2026-12-10"}]}
     */
    public function index(){
        try{
            $task= task::all();
            if(!empty($task)){
                return response()->json([
                    'status'=>200,
                    'data'=>$task
                ]);
            }
            else{
                return response()->json([
                    'status'=>204,
                    'message'=>'You do not have Task Currently. PLease Create a Task'
                ]);
            }
        }catch(Exception $e){
            return rensponse()->json([
                'Error'=>$e->getMessage()
            ]);

        }
    }

    protected function validator(array $data){
        return Validator::make($data, [
            'title'=>'required|string',
            'body'=>'required|string',
            'start_date'=>'required|date|after:yesterday',
            'end_date'=>'required|date|after_or_equal:start_date'
        ]);
    }

    /**
     * Create a task.
     *
     * @group Tasks
     * @bodyParam title string required Task title. Example: Draft project plan
     * @bodyParam body string required Task details. Example: Prepare the project timeline
    * @bodyParam start_date string required Start date in YYYY-MM-DD format, today or later. Example: 2026-12-06
    * @bodyParam end_date string required End date in YYYY-MM-DD format, on or after the start date. Example: 2026-12-10
     * @response 200 {"status":200,"message":"Your task 'Draft project plan' was successfully created!"}
     */
    public function post(Request $request){
        $validate = $this->validator($request->all());
        $validateErrors = $validate->errors();
        if($validateErrors->count()>0){
            return response()->json([
                'validation_Error'=>$validateErrors
            ]);
        }

        try{if(task::create([
            'title'=>$request['title'],
            'body'=>$request['body'],
            'start_date'=>$request['start_date'],
            'end_date'=>$request['end_date']
            ])){
                return response()->json([
                    'status'=>200,
                    'message'=> "Your task '{$request['title']}' was successfully created!"
                ]);}
        }catch(Exception $e){
            return response()->json([
                'status'=> 400,
                'Error'=>$e->getMessage(),
                'message'=> 'Sorry! something went wrong while creating your Task; PLEASE TRY AGAIN!'
            ]);
        }
    }

    /**
     * Update a task.
     *
     * @group Tasks
     * @urlParam id integer required Task ID. Example: 1
     * @bodyParam title string required Task title. Example: Draft project plan
     * @bodyParam body string required Task details. Example: Prepare the project timeline
    * @bodyParam start_date string required Start date in YYYY-MM-DD format, today or later. Example: 2026-12-06
    * @bodyParam end_date string required End date in YYYY-MM-DD format, on or after the start date. Example: 2026-12-10
     * @response 200 {"status":200,"message":"Your Task was successfully updated!"}
     */
    public function update(Request $request, $id){
        //var_dump($request->all());
       $validate = $this->validator($request->all());
        $validateErrors= $validate->errors();
        //return $validateErrors;
        //var_dump($validateErrors);
        
        if($validateErrors->count()>0){
            return response()->json([
                'validation_Error'=>$validateErrors
            ]);
        }
        else{

            $task= task::findOrFail($id);
            
            $task->title= $request->title;
            $task->body= $request->body;
            $task->start_date= $request->start_date;
            $task->end_date =$request->end_date;
            try{if($task->save()){
                return response()->json([
                    'status'=>200,
                    'message'=>'Your Task was successfully updated!'
                ]);}
            }catch(Exception $e){
                return response()->json([
                    'Error_message'=>$e->getMessage()
                ]);
            }

        }
        
       

    }

    /**
     * Delete a task.
     *
     * @group Tasks
     * @urlParam id integer required Task ID. Example: 1
     */
    public function delete($id){
        task::delete($id);

    }
}
